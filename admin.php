<?php
require_once __DIR__.'/bootstrap.php'; require_admin();
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 if(($_POST['action']??'')==='upload'&&!empty($_FILES['plan']['tmp_name'])){
  $ext=strtolower(pathinfo($_FILES['plan']['name'],PATHINFO_EXTENSION));
  if(in_array($ext,['jpg','jpeg','png','svg','gif','webp'],true)){
   $file='plan-'.bin2hex(random_bytes(8)).'.'.$ext;
   move_uploaded_file($_FILES['plan']['tmp_name'],__DIR__.'/uploads/'.$file);
   @chmod(__DIR__.'/uploads/'.$file,0644);
   $name=trim($_POST['nazwa']); $stmt=$db->prepare('INSERT INTO podklad (nazwa,nazwa_pliku) VALUES (?,?)');
   $stmt->bind_param('ss',$name,$file);$stmt->execute();$message='Podkład dodany.';
  }else{$message='Nieobsługiwany format podkładu.';}
 }
 if(($_POST['action']??'')==='upload_video'&&!empty($_FILES['video']['tmp_name'])){
  $slot=($_POST['video_slot']==='film2')?'film2.mp4':'film1.mp4';
  $ext=strtolower(pathinfo($_FILES['video']['name'],PATHINFO_EXTENSION));
  if($ext==='mp4'){
   move_uploaded_file($_FILES['video']['tmp_name'],__DIR__.'/media/'.$slot);
   @chmod(__DIR__.'/media/'.$slot,0644);
   $message='Zaktualizowano plik media/'.$slot;
  }else{$message='Dozwolony jest wyłącznie format .mp4.';}
 }
 if(($_POST['action']??'')==='delete'){
  $id=(int)$_POST['idpod'];$stmt=$db->prepare('DELETE FROM podklad WHERE idpod=?');$stmt->bind_param('i',$id);$stmt->execute();$message='Podkład usunięty.';
 }
}
$plans=$db->query('SELECT * FROM podklad ORDER BY idpod')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administracja</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="style.css" rel="stylesheet"></head><body><?php require __DIR__.'/header.php';?>
<main class="container py-4">
<?php if($message):?><div class="alert alert-info"><?=e($message)?></div><?php endif;?>
<div class="row g-4">
<div class="col-lg-5">
  <div class="card mb-4"><div class="card-body"><h1 class="h4">Dodaj podkład</h1>
  <form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="upload">
  <div class="mb-3"><label class="form-label">Nazwa piętra lub budynku</label><input class="form-control" name="nazwa" required></div><div class="mb-3"><label class="form-label">Plik podkładu</label><input class="form-control" type="file" name="plan" accept="image/*,.svg" required></div><button class="btn btn-primary">Prześlij podkład</button></form></div></div>

  <div class="card"><div class="card-body"><h2 class="h4">Filmy ArchiCAD (MP4)</h2>
  <form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="upload_video">
  <div class="mb-3"><label class="form-label">Wybierz film</label><select class="form-select" name="video_slot"><option value="film1">Film 1 – wnętrze (media/film1.mp4)</option><option value="film2">Film 2 – otoczenie (media/film2.mp4)</option></select></div>
  <div class="mb-3"><label class="form-label">Plik wideo (.mp4)</label><input class="form-control" type="file" name="video" accept="video/mp4" required></div><button class="btn btn-success">Wgraj film MP4</button></form></div></div>
</div>
<div class="col-lg-7"><div class="card"><div class="card-body"><h2 class="h4">Podkłady</h2><div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Nazwa</th><th>Plik</th><th></th></tr></thead><tbody><?php foreach($plans as$p):?><tr><td><?=$p['idpod']?></td><td><?=e($p['nazwa'])?></td><td><?=e($p['nazwa_pliku'])?></td><td><form method="post" onsubmit="return confirm('Usunąć podkład i przypisane środki?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="idpod" value="<?=$p['idpod']?>"><button class="btn btn-sm btn-outline-danger">Usuń</button></form></td></tr><?php endforeach;?></tbody></table></div></div></div></div>
</div></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>