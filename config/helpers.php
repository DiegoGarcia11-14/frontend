<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function require_post_json(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '', true);
    if (!is_array($data)) {
        $data = $_POST;
    }
    return is_array($data) ? $data : [];
}

function clean_text(string $text): string
{
    $text = trim($text);
    $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
    return $text;
}

function normalizar(string $texto): string
{
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $replace = [
        'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n'
    ];
    $texto = strtr($texto, $replace);
    $texto = preg_replace('/[^a-z0-9\s]/u', ' ', $texto) ?? $texto;
    $texto = preg_replace('/\s+/u', ' ', $texto) ?? $texto;
    return trim($texto);
}

function tokenizar(string $texto): array
{
    $norm = normalizar($texto);
    if ($norm === '') return [];
    $stop = ['que','como','cual','cuales','donde','cuando','quien','de','del','la','el','los','las','un','una','unos','unas','por','para','con','sin','mi','su','se','al','lo','en','y','o','a','es','esta','estan','hay','hacer','debo','tengo','puedo','me','que','si','no'];
    $parts = explode(' ', $norm);
    $tokens = [];
    foreach ($parts as $p) {
        if ($p === '' || strlen($p) < 2) continue;
        if (in_array($p, $stop, true)) continue;
        $tokens[$p] = true;
    }
    return array_keys($tokens);
}
