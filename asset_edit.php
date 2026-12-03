<?php
require_once __DIR__.'/bootstrap.php'; require_login();
$message='';
$editId=(int)($_GET['id']??0);
$current=null;
if($editId>0){
 $stmt=$db->prepare('SELECT * FROM srodek WHERE ids=?');
 $stmt->bind_param('i',$editId); $stmt->execute();
 $current=$stmt->get_result()->fetch_assoc();
}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
 if(($_POST['action']??'save')==='delete'){
  $deleteId=(int)$_POST['ids'];
  $stmt=$db->prepare('DELETE FROM srodek WHERE ids=?');
  $stmt->bind_param('i',$deleteId); $stmt->execute();
  header('Location: assets.php'); exit;
 }
 if(!empty($_POST['ids'])){
  $ids=(int)$_POST['ids'];
  $idpod=(int)$_POST['idpod']; $idpom=(int)$_POST['idpom']; $idtyp=(int)$_POST['idtyp']; $idnazwa=(int)$_POST['idnazwa']; $nazwa=trim($_POST['nazwa']); $ident=trim($_POST['identyfikator']); $koszt=(float)$_POST['koszt']; $data=$_POST['datatime']; $x=(float)$_POST['x']; $y=(float)$_POST['y']; $uwagi=trim($_POST['uwagi']);
  $stmt=$db->prepare('UPDATE srodek SET idpod=?,idpom=?,idtyp=?,idnazwa=?,nazwa=?,identyfikator=?,koszt=?,datatime=?,X_srodka=?,Y_srodka=?,uwagi=? WHERE ids=?');
  $stmt->bind_param('iiiissdsddsi',$idpod,$idpom,$idtyp,$idnazwa,$nazwa,$ident,$koszt,$data,$x,$y,$uwagi,$ids);
  $stmt->execute(); $message='Środek został zaktualizowany.';$editId=$ids;
  $stmt=$db->prepare('SELECT * FROM srodek WHERE ids=?');$stmt->bind_param('i',$ids);$stmt->execute();$current=$stmt->get_result()->fetch_assoc();
 } else {
 $stmt=$db->prepare('INSERT INTO srodek (idp,idpod,idpom,idtyp,idnazwa,nazwa,identyfikator,koszt,datatime,X_srodka,Y_srodka,uwagi) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
 $idp=(int)user()['id']; $idpod=(int)$_POST['idpod']; $idpom=(int)$_POST['idpom']; $idtyp=(int)$_POST['idtyp']; $idnazwa=(int)$_POST['idnazwa']; $nazwa=trim($_POST['nazwa']); $ident=trim($_POST['identyfikator']); $koszt=(float)$_POST['koszt']; $data=$_POST['datatime']; $x=(float)$_POST['x']; $y=(float)$_POST['y']; $uwagi=trim($_POST['uwagi']);
 $stmt->bind_param('iiiiissdsdds',$idp,$idpod,$idpom,$idtyp,$idnazwa,$nazwa,$ident,$koszt,$data,$x,$y,$uwagi);
 $stmt->execute(); $message='Środek został zapisany.';
 }
}
$plans=$db->query('SELECT * FROM podklad')->fetch_all(MYSQLI_ASSOC);$rooms=$db->query('SELECT * FROM pomieszczenie')->fetch_all(MYSQLI_ASSOC);$types=$db->query('SELECT * FROM typ_srodka')->fetch_all(MYSQLI_ASSOC);$names=$db->query('SELECT * FROM nazwa_srodka')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dodaj środek</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="style.css" rel="stylesheet"></head><body><?php require __DIR__.'/header.php';?>
<main class="container py-4"><div class="col-lg-9 mx-auto"><div class="card shadow-sm"><div class="card-body p-4"><h1 class="h3"><?= $current?'Edytuj':'Dodaj' ?> środek trwały lub wyposażenie</h1>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<form method="post" class="row g-3"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="ids" value="<?=$current?$current['ids']:0?>">
<div class="col-md-6"><label class="form-label">Nazwa</label><input class="form-control" name="nazwa" value="<?=e($current['nazwa']??'')?>" required></div><div class="col-md-6"><label class="form-label">Identyfikator</label><input class="form-control" name="identyfikator" value="<?=e($current['identyfikator']??'')?>" required></div>
<div class="col-md-4"><label class="form-label">Typ ikony</label><select class="form-select" name="idnazwa"><?php foreach($names as $v):?><option value="<?=$v['idnazwa']?>" <?=$current&&$current['idnazwa']==$v['idnazwa']?'selected':''?>><?=e($v['nazwa'])?></option><?php endforeach;?></select></div>
<div class="col-md-4"><label class="form-label">Typ środka</label><select class="form-select" name="idtyp"><?php foreach($types as $v):?><option value="<?=$v['idtyp']?>" <?=$current&&$current['idtyp']==$v['idtyp']?'selected':''?>><?=e($v['nazwa'])?></option><?php endforeach;?></select></div>
<div class="col-md-4"><label class="form-label">Pomieszczenie</label><select class="form-select" name="idpom"><?php foreach($rooms as $v):?><option value="<?=$v['idpom']?>" <?=$current&&$current['idpom']==$v['idpom']?'selected':''?>><?=e($v['nazwa'])?></option><?php endforeach;?></select></div>
<div class="col-md-4"><label class="form-label">Podkład</label><select class="form-select" name="idpod"><?php foreach($plans as $v):?><option value="<?=$v['idpod']?>" <?=$current&&$current['idpod']==$v['idpod']?'selected':''?>><?=e($v['nazwa'])?></option><?php endforeach;?></select></div>
<div class="col-md-4"><label class="form-label">Koszt</label><input class="form-control" type="number" min="0" step="0.01" name="koszt" value="<?=e((string)($current['koszt']??'0'))?>"></div><div class="col-md-4"><label class="form-label">Data rejestracji</label><input class="form-control" type="date" name="datatime" value="<?=e($current['datatime']??date('Y-m-d'))?>" required></div>
<div class="col-md-3"><label class="form-label">Pozycja X</label><input class="form-control" type="number" min="0" max="920" name="x" value="<?=$current?$current['X_srodka']:460?>" required></div><div class="col-md-3"><label class="form-label">Pozycja Y</label><input class="form-control" type="number" min="0" max="520" name="y" value="<?=$current?$current['Y_srodka']:260?>" required></div>
<div class="col-md-6"><label class="form-label">Uwagi</label><input class="form-control" name="uwagi" value="<?=e($current['uwagi']??'')?>"></div><div class="col-12"><button class="btn btn-primary">Zapisz środek</button><?php if($current):?> <button class="btn btn-outline-danger" name="action" value="delete" onclick="return confirm('Usunąć środek?')">Usuń środek</button><?php endif;?></div></form>
</div></div></div></main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>