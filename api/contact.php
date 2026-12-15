<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
if (!empty($_POST['website'])) { echo '{"ok":true}'; exit; } // honeypot

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');
// extra fields sent by the service-page quote forms
$zip  = trim($_POST['zip'] ?? '');
$time = trim($_POST['time'] ?? '');
$est  = trim($_POST['estimate'] ?? '');

if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 7) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter your name and a valid phone number.']);
    exit;
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'That email address does not look right.']);
    exit;
}

if ($zip !== '' && !preg_match('/^\d{5}$/', $zip)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter a 5-digit ZIP code.']);
    exit;
}
$extra = array_filter([$zip !== '' ? 'ZIP: ' . $zip : '', $time !== '' ? 'Preferred time: ' . $time : '', $est !== '' ? 'Ballpark shown: ' . $est : ''], 'strlen');
if ($extra) $message = trim($message . "\n" . implode(' | ', $extra));

$row = [
    mb_substr($name, 0, 120), mb_substr($phone, 0, 40), mb_substr($email, 0, 160),
    mb_substr($service, 0, 80), mb_substr($message, 0, 3000), $_SERVER['REMOTE_ADDR'] ?? '',
];

try {
    $pdo = new PDO('mysql:host=' . DB['host'] . ';dbname=' . DB['name'] . ';charset=utf8mb4', DB['user'], DB['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
    $pdo->prepare('INSERT INTO leads (name, phone, email, service, message, ip) VALUES (?,?,?,?,?,?)')->execute($row);
} catch (Throwable $e) {
    // Database not available yet: keep the lead in a local file so nothing is lost.
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($dir . '/leads.log', date('c') . ' ' . json_encode($row, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
}
echo json_encode(['ok' => true]);
