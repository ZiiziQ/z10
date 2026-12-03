<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$configFile = __DIR__ . '/config.php';
if (is_file($configFile)) {
    require $configFile;
}

$host = getenv('PAS_DB_HOST') ?: ($DB_HOST ?? '');
$name = getenv('PAS_DB_NAME') ?: ($DB_NAME ?? '');
$user = getenv('PAS_DB_USER') ?: ($DB_USER ?? '');
$pass = getenv('PAS_DB_PASS') ?: ($DB_PASS ?? '');
$port = (int)(getenv('PAS_DB_PORT') ?: ($DB_PORT ?? 3306));

if ($host === '' || $name === '' || $user === '') {
    $db = null;
    return;
}

try {
    $db = new mysqli($host, $user, $pass, $name, $port);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    $db = null;
}
