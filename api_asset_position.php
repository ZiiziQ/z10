<?php
require_once __DIR__.'/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
if (!is_logged()) {
  http_response_code(401);
  echo json_encode(['ok'=>false,'error'=>'Wymagane logowanie']);
  exit;
}
$id=(int)($_POST['id']??0);
$x=(float)($_POST['x']??-1);
$y=(float)($_POST['y']??-1);
if($id<1||$x<0||$x>920||$y<0||$y>520){
  http_response_code(400);
  echo json_encode(['ok'=>false,'error'=>'Nieprawidłowe dane']);
  exit;
}
$stmt=$db->prepare('UPDATE srodek SET X_srodka=?,Y_srodka=? WHERE ids=?');
$stmt->bind_param('ddi',$x,$y,$id);
$stmt->execute();
echo json_encode(['ok'=>true,'x'=>$x,'y'=>$y]);
