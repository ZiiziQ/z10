<?php
require_once __DIR__ . '/bootstrap.php';
require_login();

$plans = $db->query('SELECT idpod,nazwa,nazwa_pliku FROM podklad ORDER BY nazwa')->fetch_all(MYSQLI_ASSOC);
$planId = (int)($_GET['plan'] ?? ($plans[0]['idpod'] ?? 0));
$activePlan = null;
foreach ($plans as $plan) {
    if ((int)$plan['idpod'] === $planId) {
        $activePlan = $plan;
        break;
    }
}

$planBackground = 'assets/floor-plan.svg';
if ($activePlan) {
    $fileName = $activePlan['nazwa_pliku'];
    if (is_file(__DIR__ . '/uploads/' . $fileName)) {
        $planBackground = 'uploads/' . rawurlencode($fileName);
    } elseif (is_file(__DIR__ . '/assets/' . $fileName)) {
        $planBackground = 'assets/' . rawurlencode($fileName);
    }
}

$defaultAvatar = 'avatars/default.png';
foreach (['default.png', 'Default.png', 'deafault.png', 'default.jpg', 'default.svg'] as $candidate) {
    if (is_file(__DIR__ . '/avatars/' . $candidate)) {
        $defaultAvatar = 'avatars/' . $candidate;
        break;
    }
}

$assets = $db->prepare('SELECT s.ids,s.nazwa,s.identyfikator,s.X_srodka Xs,s.Y_srodka Ys,n.nazwa_pliku,p.nazwa pomieszczenie FROM srodek s JOIN nazwa_srodka n ON n.idnazwa=s.idnazwa LEFT JOIN pomieszczenie p ON p.idpom=s.idpom WHERE s.idpod=? ORDER BY s.ids');
$assets->bind_param('i', $planId);
$assets->execute();
$assetRows = $assets->get_result()->fetch_all(MYSQLI_ASSOC);

$employees = $db->prepare('SELECT idp,nazwisko,stan,X_pracownika Xs,Y_pracownika Ys,nazwa_pliku_fotki_pracownika foto FROM pracownik WHERE (idpod=? OR idpod IS NULL) ORDER BY idp');
$employees->bind_param('i', $planId);
$employees->execute();
$employeeRows = $employees->get_result()->fetch_all(MYSQLI_ASSOC);

$stateLabels = [0 => 'Brak', 1 => 'Praca lokalna', 2 => 'Praca zdalna online', 4 => 'Dyżur pod telefonem', 5 => 'Praca lokalna u klienta', 6 => 'Po pracy', 7 => 'Urlop', 8 => 'L4'];
$stateIcons = [0 => '', 1 => '', 2 => '🔌', 4 => '📞', 5 => '⚒️', 6 => '🌙', 7 => '☀️', 8 => '🛏️'];
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Wizualizacja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css?v=3" rel="stylesheet">
</head>
<body data-edit-assets="true">
<?php require __DIR__ . '/header.php'; ?>
<main class="container-fluid py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 px-lg-5">
    <div>
      <h1 class="h3 mb-0">Wizualizacja budynku</h1>
      <small class="text-muted">Przeciągnij ikonę sprzętu lub pracownika (Drag & Drop), aby zapisać nowe położenie. <span class="badge bg-success ms-1">AJAX Live</span></small>
    </div>
    <form class="d-flex gap-2" method="get">
      <select class="form-select" name="plan" onchange="this.form.submit()">
        <?php foreach ($plans as $p): ?>
          <option value="<?= $p['idpod'] ?>" <?= (int)$p['idpod'] === $planId ? 'selected' : '' ?>><?= e($p['nazwa']) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>

  <div class="map-shell" id="map" data-plan="<?= $planId ?>" data-default-avatar="<?= e($defaultAvatar) ?>" style="background-image:url('<?= e($planBackground) ?>')">
    <div id="assets-layer">
      <?php foreach ($assetRows as $a):
        $lx = $a['Xs'] / 920 * 100;
        $ly = $a['Ys'] / 520 * 100;
      ?>
        <div class="asset-marker" data-id="<?= $a['ids'] ?>" data-x="<?= $a['Xs'] ?>" data-y="<?= $a['Ys'] ?>" title="<?= e($a['nazwa']) ?> (<?= e($a['identyfikator']) ?>) – <?= e($a['pomieszczenie'] ?? '') ?>" style="left:<?= $lx ?>%;top:<?= $ly ?>%">
          <img src="assets/<?= e($a['nazwa_pliku']) ?>" alt="">
          <span><?= e($a['identyfikator']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="employees-layer">
      <?php foreach ($employeeRows as $em):
        if ((int)$em['stan'] === 0) continue;
        $lx = $em['Xs'] / 920 * 100;
        $ly = $em['Ys'] / 520 * 100;
        $fotoFile = basename(trim((string)($em['foto'] ?? '')));
        if ($fotoFile !== '' && is_file(__DIR__ . '/avatars/' . $fotoFile)) {
            $fotoSrc = 'avatars/' . rawurlencode($fotoFile);
        } else {
            $fotoSrc = $defaultAvatar;
        }
      ?>
        <div class="employee-marker" data-idp="<?= $em['idp'] ?>" data-state="<?= $em['stan'] ?>" title="<?= e($em['nazwisko']) ?> – <?= $stateLabels[(int)$em['stan']] ?>" style="left:<?= $lx ?>%;top:<?= $ly ?>%">
          <img src="<?= e($fotoSrc) ?>" onerror="if(this.getAttribute('src')!=='<?= e($defaultAvatar) ?>'){this.src='<?= e($defaultAvatar) ?>';}else{this.onerror=null;this.src='assets/default.svg';}" alt="<?= e($em['nazwisko']) ?>">
          <span class="state-badge"><?= $stateIcons[(int)$em['stan']] ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="text-center text-muted small mt-2">
    Legenda stanów: 🟢 1: praca lokalna | 🔌 2: zdalna (nieb. puls) | 📞 4: dyżur (czerw. puls) | ⚒️ 5: u klienta (ziel. puls) | 🌙 6: po pracy | ☀️ 7: urlop | 🛏️ 8: L4
  </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js?v=5"></script>
</body>
</html>