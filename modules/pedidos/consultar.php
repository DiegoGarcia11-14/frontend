<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

header('Content-Type: application/json; charset=utf-8');
$user = require_login_api();

$codigo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = require_post_json();
    $codigo = clean_text((string)($input['codigo'] ?? ''));
} else {
    $codigo = clean_text((string)($_GET['codigo'] ?? ''));
}
$codigo = strtoupper($codigo);
if ($codigo === '' || !preg_match('/^PED-\d{1,6}$/', $codigo)) {
    json_response(['ok' => false, 'error' => 'Ingrese un código válido (ejemplo: PED-001).'], 400);
}

$pdo = db();
$st = $pdo->prepare('SELECT * FROM pedidos WHERE codigo = ? LIMIT 1');
$st->execute([$codigo]);
$pedido = $st->fetch();

if ($pedido) {
    $respuesta = "Pedido {$pedido['codigo']}: etapa {$pedido['etapa']}, ubicación {$pedido['ubicacion']}, avance {$pedido['avance']}%, estado {$pedido['estado']}.";
    $ins = $pdo->prepare('INSERT INTO consultas (usuario_id,pregunta,tipo,resultado,pedido_id,respuesta_mostrada) VALUES (?,?,?,?,?,?)');
    $ins->execute([$user['id'], $codigo, 'pedido', 'encontrado', $pedido['id'], $respuesta]);
    json_response(['ok' => true, 'resultado' => 'encontrado', 'pedido' => [
        'codigo' => $pedido['codigo'],
        'etapa' => $pedido['etapa'],
        'ubicacion' => $pedido['ubicacion'],
        'avance' => (int)$pedido['avance'],
        'estado' => $pedido['estado'],
        'fecha_actualizacion' => $pedido['fecha_actualizacion'],
    ]]);
}

$msg = "No se encontró el pedido {$codigo}. Verifique el código o consulte con Planeamiento.";
$ins = $pdo->prepare('INSERT INTO consultas (usuario_id,pregunta,tipo,resultado,respuesta_mostrada) VALUES (?,?,?,?,?)');
$ins->execute([$user['id'], $codigo, 'pedido', 'no_encontrado', $msg]);
$consultaId = (int)$pdo->lastInsertId();
$resp = $pdo->query("SELECT id, area, rol FROM responsables WHERE area='Planeamiento' AND activo=1 LIMIT 1")->fetch();
if ($resp) {
    $der = $pdo->prepare('INSERT INTO derivaciones (consulta_id,responsable_id,motivo,estado) VALUES (?,?,?,?)');
    $der->execute([$consultaId, $resp['id'], 'Pedido no encontrado: ' . $codigo, 'Pendiente']);
}
json_response(['ok' => true, 'resultado' => 'no_encontrado', 'mensaje' => $msg, 'derivar_a' => $resp ? ['area'=>$resp['area'],'rol'=>$resp['rol']] : null]);
