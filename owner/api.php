<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
ini_set('display_errors', '0');

function respond(int $status, array $payload): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

$configPath = dirname(__DIR__, 2) . '/.novarisagent-deploy/owner-api-config.php';
if (!is_file($configPath) || !is_readable($configPath)) {
    respond(503, ['error' => 'Private service configuration is incomplete.']);
}
$config = require $configPath;
if (!is_array($config) || empty($config['username']) || empty($config['password'])) {
    respond(503, ['error' => 'Private service configuration is incomplete.']);
}

$action = (string)($_GET['action'] ?? '');
$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if ($method === 'GET' && $action === 'reports') {
    $endpoint = 'https://topherai.app.n8n.cloud/webhook/novaris-owner-reports';
    $body = null;
} elseif ($method === 'POST' && $action === 'chat') {
    $raw = file_get_contents('php://input', false, null, 0, 12001);
    if ($raw === false || strlen($raw) > 12000) {
        respond(413, ['error' => 'Message is too large.']);
    }
    $input = json_decode($raw, true);
    $message = is_array($input) ? trim((string)($input['message'] ?? '')) : '';
    if ($message === '' || strlen($message) > 8000) {
        respond(400, ['error' => 'Enter a message under 8,000 bytes.']);
    }
    $endpoint = 'https://topherai.app.n8n.cloud/webhook/novaris-owner-chat';
    $body = json_encode(['message' => $message], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} else {
    respond(404, ['error' => 'Not found.']);
}

if (!function_exists('curl_init')) {
    respond(503, ['error' => 'Private service is unavailable.']);
}

$handle = curl_init($endpoint);
$options = [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 90,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
    CURLOPT_USERPWD => (string)$config['username'] . ':' . (string)$config['password'],
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
];
if ($method === 'POST') {
    $options[CURLOPT_POST] = true;
    $options[CURLOPT_POSTFIELDS] = $body;
}
curl_setopt_array($handle, $options);
$responseBody = @curl_exec($handle);
$status = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
curl_close($handle);

if (!is_string($responseBody) || $status < 200 || $status >= 300) {
    respond(502, ['error' => 'Private service is unavailable.']);
}
http_response_code(200);
echo $responseBody;
