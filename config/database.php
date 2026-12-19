<?php
// Configuration and shared helpers for all pages.
$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
if (is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if ($key !== '') $_ENV[$key] = trim($value, " \t\n\r\0\x0B\"'");
    }
}

$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $isHttps,
        'httponly' => true, 'samesite' => 'Strict'
    ]);
    session_start();
}

$db = @new mysqli(
    $_ENV['DB_HOST'] ?? 'localhost',
    $_ENV['DB_USER'] ?? 'root',
    $_ENV['DB_PASSWORD'] ?? '',
    $_ENV['DB_NAME'] ?? 'spendmo',
    (int)($_ENV['DB_PORT'] ?? 3306)
);
if ($db->connect_error) {
    error_log('SpendMo database connection failed: ' . $db->connect_error);
    http_response_code(500);
    exit('Database tidak dapat dihubungi. Periksa konfigurasi lokal dan log server.');
}
$db->set_charset('utf8mb4');

function q($sql, $types = '', $params = []) {
    global $db;
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        error_log('SpendMo database query preparation failed.');
        http_response_code(500);
        exit('Permintaan tidak dapat diproses.');
    }
    if ($types) $stmt->bind_param($types, ...$params);
    if (!$stmt->execute()) {
        error_log('SpendMo database query execution failed.');
        http_response_code(500);
        exit('Permintaan tidak dapat diproses.');
    }
    $res = $stmt->get_result();
    return $res ? $res : $stmt;
}
function rp($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function wajib_login() {
    if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
}
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field() { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function verifikasi_csrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        exit('Permintaan kedaluwarsa atau tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}
function flash($pesan) { $_SESSION['flash'] = $pesan; }
