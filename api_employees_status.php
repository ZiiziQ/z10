<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

$planId = (int)($_GET['plan'] ?? 1);
$stmt = $db->prepare('SELECT idp, nazwisko, stan, X_pracownika Xs, Y_pracownika Ys, nazwa_pliku_fotki_pracownika foto FROM pracownik WHERE (idpod = ? OR idpod IS NULL) AND stan != 0 ORDER BY idp');
$stmt->bind_param('i', $planId);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode(['ok' => true, 'employees' => $rows], JSON_UNESCAPED_UNICODE);