<?php
declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

foreach (['uploads', 'avatars', 'media'] as $dir) {
    if (!is_dir(__DIR__ . '/' . $dir)) {
        @mkdir(__DIR__ . '/' . $dir, 0777, true);
    }
}

require_once __DIR__ . '/db.php';

$scriptName = basename($_SERVER['SCRIPT_NAME'] ?? '');
$publicPages = [
    'index.php',
    'visualization.php',
    'assets.php',
    'media.php',
    'api_employees_status.php',
    'login.php',
    'register.php',
    'logout.php'
];
if (!in_array($scriptName, $publicPages, true) && !is_logged()) {
    header('Location: login.php', true, 303);
    exit;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged(): bool {
    return user() !== null;
}

function require_login(): void {
    if (!is_logged()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (user()['role'] !== 'admin') {
        http_response_code(403);
        exit('Brak uprawnień administratora.');
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Nieprawidłowy token formularza.');
    }
}