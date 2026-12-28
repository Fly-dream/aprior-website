<?php
declare(strict_types=1);
ini_set('display_errors', '0');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function finish(int $code): void {
    http_response_code($code);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') finish(405);

// The secret lives outside the site document root.
$private = dirname(__DIR__, 2) . '/aprior-mail';
$secret = @file_get_contents($private . '/secret');
if ($secret === false || strlen(trim($secret)) < 32) finish(503);
$secret = trim($secret);

$body = file_get_contents('php://input', false, null, 0, 1024);
$stamp = $_SERVER['HTTP_X_APRIOR_TIMESTAMP'] ?? '';
$signature = $_SERVER['HTTP_X_APRIOR_SIGNATURE'] ?? '';
if ($body === false || !ctype_digit($stamp) || abs(time() - (int)$stamp) > 120) finish(403);
if (!hash_equals(hash_hmac('sha256', $stamp . '.' . $body, $secret), $signature)) finish(403);

$data = json_decode($body, true);
if (!is_array($data)) finish(400);
$to = $data['to'] ?? '';
$purpose = $data['purpose'] ?? '';
$code = $data['code'] ?? '';
$templates = [
    'verify' => ['Your Aprior verification code', 'Use this code to verify your email address.'],
    'reset' => ['Your Aprior password reset code', 'Use this code to reset your Aprior password.'],
];
if (!is_string($to) || !is_string($purpose) || !is_string($code)
    || strlen($to) > 254 || !filter_var($to, FILTER_VALIDATE_EMAIL)
    || !isset($templates[$purpose]) || !preg_match('/^\d{6}$/D', $code)) finish(400);

// Cap hourly volume so a leaked secret cannot flood the mail host.
umask(0077);
$handle = fopen($private . '/quota', 'c+');
if (!$handle || !flock($handle, LOCK_EX)) finish(503);
$hour = gmdate('YmdH');
[$seen, $count] = array_pad(explode(' ', trim((string)stream_get_contents($handle))), 2, '0');
$count = $seen === $hour ? (int)$count : 0;
if ($count >= 200) finish(429);
ftruncate($handle, 0);
rewind($handle);
fwrite($handle, $hour . ' ' . ($count + 1));
fclose($handle);

[$subject, $intro] = $templates[$purpose];
$text = "$intro\r\n\r\n$code\r\n\r\nThe code expires in 30 minutes. If you did not request it, ignore this email.\r\n";
$headers = [
    'From' => 'Aprior <noreply@aprior.ai>',
    'Reply-To' => 'hi@aprior.ai',
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
];
finish(mail($to, $subject, $text, $headers, '-fnoreply@aprior.ai') ? 204 : 502);
