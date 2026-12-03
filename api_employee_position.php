<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (!is_logged()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method Not Allowed']);
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$x = max(0, min(920, (float)($_POST['x'] ?? 0)));
$y = max(0, min(520, (float)($_POST['y'] ?? 0)));

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid ID']);
    exit;
}

$stmt = $db->prepare('UPDATE pracownik SET X_pracownika = ?, Y_pracownika = ? WHERE idp = ?');
$stmt->bind_param('ddi', $x, $y, $id);
$ok = $stmt->execute();

echo json_encode(['ok' => $ok, 'id' => $id, 'x' => $x, 'y' => $y]);