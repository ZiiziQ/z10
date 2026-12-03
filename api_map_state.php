<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if (!is_logged()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

$planId = (int)($_GET['plan'] ?? 1);

$stmtAssets = $db->prepare('SELECT s.ids, s.nazwa, s.identyfikator, s.X_srodka Xs, s.Y_srodka Ys, n.nazwa_pliku, p.nazwa pomieszczenie FROM srodek s JOIN nazwa_srodka n ON n.idnazwa = s.idnazwa LEFT JOIN pomieszczenie p ON p.idpom = s.idpom WHERE s.idpod = ? ORDER BY s.ids');
$stmtAssets->bind_param('i', $planId);
$stmtAssets->execute();
$assets = $stmtAssets->get_result()->fetch_all(MYSQLI_ASSOC);

$stmtEmp = $db->prepare('SELECT idp, nazwisko, stan, X_pracownika Xs, Y_pracownika Ys, nazwa_pliku_fotki_pracownika foto FROM pracownik WHERE (idpod = ? OR idpod IS NULL) AND stan != 0 ORDER BY idp');
$stmtEmp->bind_param('i', $planId);
$stmtEmp->execute();
$employees = $stmtEmp->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'ok' => true,
    'assets' => $assets,
    'employees' => $employees
], JSON_UNESCAPED_UNICODE);