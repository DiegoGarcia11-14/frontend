<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $driver = strtolower(getenv('DB_DRIVER') ?: 'mysql');
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    if ($driver === 'sqlite') {
        $path = getenv('DB_PATH') ?: __DIR__ . '/../database/textilia_ai.sqlite';
        $pdo = new PDO('sqlite:' . $path, null, null, $options);
        $pdo->exec('PRAGMA foreign_keys = ON');
        return $pdo;
    }

    if ($driver !== 'mysql') {
        throw new RuntimeException('DB_DRIVER debe ser mysql o sqlite.');
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $db = getenv('DB_NAME') ?: 'textilia_ai';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $charset = 'utf8mb4';
    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
    $options[PDO::ATTR_EMULATE_PREPARES] = false;
    $pdo = new PDO($dsn, $user, $pass, $options);
    return $pdo;
}
