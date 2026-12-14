<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/normalizar.php';
require_once __DIR__ . '/puntuacion.php';

header('Content-Type: application/json; charset=utf-8');
$user = require_login_api();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Método no permitido.'], 405);
}
$input = require_post_json();
$pregunta = clean_text((string)($input['pregunta'] ?? ''));
if ($pregunta === '' || mb_strlen($pregunta) < 3) {
    json_response(['ok' => false, 'error' => 'Ingrese una consulta válida (mínimo 3 caracteres).'], 400);
}
if (mb_strlen($pregunta) > 500) {
    json_response(['ok' => false, 'error' => 'La consulta es demasiado larga.'], 400);
}

$norm = normalizar($pregunta);
$tokens = tokenizar($pregunta);
$categoriaDetectada = detectar_categoria($norm);
$codigoPedido = extraer_codigo_pedido($pregunta);

$pdo = db();

// Si detecta código de pedido, priorizar consulta de pedido
if ($codigoPedido) {
    $st = $pdo->prepare('SELECT * FROM pedidos WHERE codigo = ? LIMIT 1');
    $st->execute([$codigoPedido]);
    $pedido = $st->fetch();
    if ($pedido) {
        $respuesta = "Pedido {$pedido['codigo']}: etapa {$pedido['etapa']}, ubicación {$pedido['ubicacion']}, avance {$pedido['avance']}%, estado {$pedido['estado']}.";
        $ins = $pdo->prepare('INSERT INTO consultas (usuario_id,pregunta,tipo,resultado,conocimiento_id,pedido_id,respuesta_mostrada) VALUES (?,?,?,?,NULL,?,?)');
        $ins->execute([$user['id'], $pregunta, 'pedido', 'encontrado', $pedido['id'], $respuesta]);
        json_response([
            'ok' => true,
            'tipo' => 'pedido',
            'resultado' => 'encontrado',
            'respuesta' => $respuesta,
            'pedido' => [
                'codigo' => $pedido['codigo'],
                'etapa' => $pedido['etapa'],
                'ubicacion' => $pedido['ubicacion'],
                'avance' => (int)$pedido['avance'],
                'estado' => $pedido['estado'],
                'fecha_actualizacion' => $pedido['fecha_actualizacion'],
            ],
            'fuente' => ['documento' => 'Plan de Producción Textil', 'version' => 'v1.0', 'fecha' => $pedido['fecha_actualizacion']],
        ]);
    } else {
        $ins = $pdo->prepare('INSERT INTO consultas (usuario_id,pregunta,tipo,resultado,respuesta_mostrada) VALUES (?,?,?,?,?)');
        $msg = "No se encontró el pedido {$codigoPedido} en los registros. Verifique el código o consulte con Planeamiento.";
        $ins->execute([$user['id'], $pregunta, 'pedido', 'no_encontrado', $msg]);
        $consultaId = (int)$pdo->lastInsertId();
        $resp = $pdo->query("SELECT id FROM responsables WHERE area='Planeamiento' AND activo=1 LIMIT 1")->fetch();
        if ($resp) {
            $der = $pdo->prepare('INSERT INTO derivaciones (consulta_id,responsable_id,motivo,estado) VALUES (?,?,?,?)');
            $der->execute([$consultaId, $resp['id'], 'Pedido no encontrado: ' . $codigoPedido, 'Pendiente']);
        }
        json_response([
            'ok' => true,
            'tipo' => 'pedido',
            'resultado' => 'no_encontrado',
            'respuesta' => $msg,
            'derivar_a' => $resp ? ['area' => 'Planeamiento', 'rol' => 'Analista de Planeamiento'] : null,
        ]);
    }
}

// Buscar en conocimientos
$sql = "SELECT bc.*, c.nombre AS categoria_nombre, f.nombre_documento, f.referencia, f.fecha AS fuente_fecha, f.version AS fuente_version
        FROM base_conocimientos bc
        INNER JOIN categorias c ON c.id = bc.categoria_id
        INNER JOIN fuentes f ON f.id = bc.fuente_id
        WHERE bc.estado = 1";
$rows = $pdo->query($sql)->fetchAll();

$scored = [];
foreach ($rows as $row) {
    $s = score_conocimiento($row, $norm, $tokens, $categoriaDetectada);
    $row['_score'] = $s['score'];
    $row['_coincidencias'] = $s['coincidencias'];
    $row['_razones'] = $s['razones'];
    $scored[] = $row;
}
usort($scored, function ($a, $b) { return $b['_score'] <=> $a['_score']; });
$best = $scored[0] ?? null;
$second = $scored[1] ?? null;

$umbralResponder = 40; // ajustado para consultas cortas; requiere respaldo + especificidad
$umbralAclarar = 20;
$esEspecifico = $best && $best['_coincidencias'] >= 2;
$empateAmbiguo = $best && $second && ($best['_score'] - $second['_score'] < 5) && $best['_score'] < 70;

if ($best && $best['_score'] >= $umbralResponder && $esEspecifico && !$empateAmbiguo) {
    $respuesta = $best['respuesta'];
    $ins = $pdo->prepare('INSERT INTO consultas (usuario_id,pregunta,tipo,resultado,conocimiento_id,respuesta_mostrada) VALUES (?,?,?,?,?,?)');
    $ins->execute([$user['id'], $pregunta, 'procedimiento', 'resuelto', $best['id'], $respuesta]);
    json_response([
        'ok' => true,
        'tipo' => 'procedimiento',
        'resultado' => 'resuelto',
        'respuesta' => $respuesta,
        'fuente' => [
            'documento' => $best['nombre_documento'],
            'referencia' => $best['referencia'],
            'version' => $best['version'] ?: $best['fuente_version'],
            'fecha' => $best['fecha_actualizacion'],
        ],
        'confianza' => $best['_score'],
    ]);
}

// Ambiguo: sugerir opciones
if ($best && $best['_score'] >= $umbralAclarar) {
    $opciones = [];
    foreach (array_slice($scored, 0, 3) as $c) {
        if ($c['_score'] >= $umbralAclarar) {
            $opciones[] = ['id' => $c['id'], 'pregunta' => $c['pregunta'], 'score' => $c['_score']];
        }
    }
    $ins = $pdo->prepare('INSERT INTO consultas (usuario_id,pregunta,tipo,resultado,respuesta_mostrada) VALUES (?,?,?,?,?)');
    $msg = 'No hay una coincidencia suficientemente clara. Seleccione una opción o reformule la consulta con más detalle.';
    $ins->execute([$user['id'], $pregunta, 'procedimiento', 'aclaracion', $msg]);
    json_response([
        'ok' => true,
        'tipo' => 'procedimiento',
        'resultado' => 'aclaracion',
        'respuesta' => $msg,
        'opciones' => $opciones,
        'confianza' => $best['_score'],
    ]);
}

// No encontrado: registrar y derivar
$ins = $pdo->prepare('INSERT INTO consultas (usuario_id,pregunta,tipo,resultado,respuesta_mostrada) VALUES (?,?,?,?,?)');
$msg = 'No cuento con información suficiente para responder con respaldo. Su consulta fue registrada para revisión. Por favor contacte al responsable correspondiente.';
$ins->execute([$user['id'], $pregunta, 'procedimiento', 'no_encontrado', $msg]);
$consultaId = (int)$pdo->lastInsertId();

// derivar según categoría detectada o supervisor por defecto
$area = 'Producción';
if ($categoriaDetectada === 'mantenimiento') $area = 'Mantenimiento';
elseif ($categoriaDetectada === 'calidad') $area = 'Calidad';
elseif ($categoriaDetectada === 'seguridad') $area = 'Seguridad';
elseif ($categoriaDetectada === 'pedido') $area = 'Planeamiento';
$stR = $pdo->prepare('SELECT id, area, rol FROM responsables WHERE area = ? AND activo=1 LIMIT 1');
$stR->execute([$area]);
$resp = $stR->fetch();
if (!$resp) $resp = $pdo->query("SELECT id, area, rol FROM responsables WHERE area='Producción' AND activo=1 LIMIT 1")->fetch();
if ($resp) {
    $der = $pdo->prepare('INSERT INTO derivaciones (consulta_id,responsable_id,motivo,estado) VALUES (?,?,?,?)');
    $der->execute([$consultaId, $resp['id'], 'Consulta sin coincidencia suficiente', 'Pendiente']);
}

json_response([
    'ok' => true,
    'tipo' => 'procedimiento',
    'resultado' => 'no_encontrado',
    'respuesta' => $msg,
    'derivar_a' => $resp ? ['area' => $resp['area'], 'rol' => $resp['rol']] : null,
    'confianza' => $best ? $best['_score'] : 0,
]);


