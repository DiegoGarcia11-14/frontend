<?php
declare(strict_types=1);

$path = getenv('DB_PATH') ?: '/var/lib/textilia_ai/textilia_ai.sqlite';
$schema = file_get_contents(__DIR__ . '/estructura.sqlite.sql');
$seed = file_get_contents(__DIR__ . '/datos_prueba.sql');

if ($schema === false || $seed === false) {
    throw new RuntimeException('No se pudieron leer los archivos de inicialización de SQLite.');
}

$seed = preg_replace('/^\s*USE\s+textilia_ai\s*;\s*/i', '', $seed, 1, $matches);
if ($seed === null || $matches !== 1) {
    throw new RuntimeException('No se pudo preparar el archivo de datos de ejemplo para SQLite.');
}

$pdo = new PDO('sqlite:' . $path, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$pdo->exec('PRAGMA foreign_keys = ON');
$pdo->exec($schema);

$userCount = (int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
if ($userCount === 0) {
    $pdo->exec($seed);
}
