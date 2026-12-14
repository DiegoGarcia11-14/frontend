<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

header('Content-Type: application/json; charset=utf-8');
require_role_api(['supervisor']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok'=>false,'error'=>'Método no permitido.'],405);
$in = require_post_json();
$id = (int)($in['id'] ?? 0);
if ($id <= 0) json_response(['ok'=>false,'error'=>'ID inválido.'],400);

$pdo = db();

if (isset($in['toggle_estado'])) {
    $st = $pdo->prepare('UPDATE base_conocimientos SET estado = CASE WHEN estado=1 THEN 0 ELSE 1 END, fecha_actualizacion=CURRENT_TIMESTAMP WHERE id=?');
    $st->execute([$id]);
    json_response(['ok'=>true,'toggled'=>true]);
}

$pregunta = clean_text((string)($in['pregunta'] ?? ''));
$respuesta = clean_text((string)($in['respuesta'] ?? ''));
$palabras = clean_text((string)($in['palabras_clave'] ?? ''));
$sinonimos = clean_text((string)($in['sinonimos'] ?? ''));
$categoria_id = (int)($in['categoria_id'] ?? 0);
$fuente_id = (int)($in['fuente_id'] ?? 0);
$version = clean_text((string)($in['version'] ?? 'v1.0'));
$estado = isset($in['estado']) ? (int)$in['estado'] : 1;

if ($pregunta==='' || $respuesta==='' || $palabras==='' || $categoria_id<=0 || $fuente_id<=0) {
    json_response(['ok'=>false,'error'=>'Complete los campos obligatorios.'],400);
}
$st = $pdo->prepare('UPDATE base_conocimientos SET categoria_id=?, pregunta=?, respuesta=?, palabras_clave=?, sinonimos=?, fuente_id=?, version=?, estado=?, fecha_actualizacion=CURRENT_TIMESTAMP WHERE id=?');
$st->execute([$categoria_id,$pregunta,$respuesta,$palabras,$sinonimos,$fuente_id,$version,$estado,$id]);
json_response(['ok'=>true]);
