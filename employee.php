<?php
require_once __DIR__ . '/bootstrap.php';
require_login();

$message = '';
$allowedStates = [0, 1, 2, 4, 5, 6, 7, 8];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'delete') {
        $id = (int)($_POST['idp'] ?? 0);
        if (user()['role'] !== 'admin') {
            $message = 'Usuwanie pracowników dostępne jest tylko dla administratora.';
        } elseif ($id === (int)user()['id']) {
            $message = 'Nie możesz usunąć własnego konta.';
        } else {
            $stmt = $db->prepare('DELETE FROM pracownik WHERE idp = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $message = 'Pracownik został usunięty.';
        }
    } else {
        $id = (int)($_POST['idp'] ?? 0);
        $idpod = (int)($_POST['idpod'] ?? 0);
        $state = (int)($_POST['stan'] ?? 1);
        if (!in_array($state, $allowedStates, true)) {
            $state = 1;
        }
        $x = max(0, min(920, (float)($_POST['x'] ?? 0)));
        $y = max(0, min(520, (float)($_POST['y'] ?? 0)));

        $stmt = $db->prepare('UPDATE pracownik SET idpod = ?, stan = ?, X_pracownika = ?, Y_pracownika = ? WHERE idp = ?');
        $stmt->bind_param('iiddi', $idpod, $state, $x, $y, $id);
        $stmt->execute();
        $message = 'Status i pozycja pracownika zostały zapisane.';
    }
}

$plans = $db->query('SELECT idpod, nazwa FROM podklad ORDER BY idpod')->fetch_all(MYSQLI_ASSOC);
$workers = $db->query('SELECT p.idp, p.idpod, p.nazwisko, p.stan, p.X_pracownika, p.Y_pracownika, u.nazwa AS podklad_nazwa FROM pracownik p LEFT JOIN podklad u ON u.idpod = p.idpod ORDER BY p.nazwisko')->fetch_all(MYSQLI_ASSOC);
$states = [
    0 => 'Brak',
    1 => 'Praca lokalna',
    2 => 'Praca zdalna online',
    4 => 'Dyżur pod telefonem',
    5 => 'Praca lokalna u klienta',
    6 => 'Po pracy',
    7 => 'Urlop',
    8 => 'L4'
];
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Statusy pracowników</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
<main class="container py-4">
  <div class="col-lg-10 mx-auto">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h3">Statusy pracowników</h1>
        <?php if ($message): ?>
          <div class="alert alert-success"><?= e($message) ?></div>
        <?php endif; ?>

        <form method="post" class="row g-3">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="col-md-3">
            <label class="form-label">Pracownik</label>
            <select class="form-select" name="idp" id="empSelect">
              <?php foreach ($workers as $w): ?>
                <option value="<?= $w['idp'] ?>"
                        data-idpod="<?= (int)($w['idpod'] ?? ($plans[0]['idpod'] ?? 0)) ?>"
                        data-stan="<?= $w['stan'] ?>"
                        data-x="<?= $w['X_pracownika'] ?>"
                        data-y="<?= $w['Y_pracownika'] ?>">
                  <?= e($w['nazwisko']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Podkład</label>
            <select class="form-select" name="idpod" id="planSelect">
              <?php foreach ($plans as $pl): ?>
                <option value="<?= $pl['idpod'] ?>"><?= e($pl['nazwa']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Stan</label>
            <select class="form-select" name="stan" id="stanSelect">
              <?php foreach ($states as $k => $v): ?>
                <option value="<?= $k ?>"><?= e($v) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-1">
            <label class="form-label">X</label>
            <input class="form-control" type="number" min="0" max="920" step="1" name="x" id="empX" value="<?= e((string)($workers[0]['X_pracownika'] ?? 460)) ?>">
          </div>
          <div class="col-md-2">
            <label class="form-label">Y</label>
            <input class="form-control" type="number" min="0" max="520" step="1" name="y" id="empY" value="<?= e((string)($workers[0]['Y_pracownika'] ?? 220)) ?>">
          </div>
          <div class="col-12">
            <button class="btn btn-primary">Zapisz status</button>
          </div>
        </form>

        <hr>

        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead>
              <tr>
                <th>Pracownik</th>
                <th>Podkład</th>
                <th>Stan</th>
                <th>Pozycja X/Y</th>
                <th>Akcja</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($workers as $w): ?>
                <tr>
                  <td><?= e($w['nazwisko']) ?></td>
                  <td><?= e($w['podklad_nazwa'] ?? 'Brak (nieprzypisany)') ?></td>
                  <td><?= e($states[(int)$w['stan']] ?? 'Brak') ?></td>
                  <td><?= $w['X_pracownika'] ?> / <?= $w['Y_pracownika'] ?></td>
                  <td>
                    <?php if (user()['role'] === 'admin' && ((int)$w['idp']) !== (int)user()['id']): ?>
                      <form method="post" class="d-inline" onsubmit="return confirm('Na pewno usunąć pracownika <?= e($w['nazwisko']) ?> i przypisane mu środki?')">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="idp" value="<?= $w['idp'] ?>">
                        <button class="btn btn-sm btn-outline-danger">Usuń pracownika</button>
                      </form>
                    <?php else: ?>
                      <span class="text-muted small">Twoje konto</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const empSelect = document.getElementById('empSelect');
function syncWorkerFields() {
  const opt = empSelect.options[empSelect.selectedIndex];
  if (!opt) return;
  if (opt.dataset.idpod && opt.dataset.idpod !== '0') {
    document.getElementById('planSelect').value = opt.dataset.idpod;
  }
  document.getElementById('stanSelect').value = opt.dataset.stan;
  document.getElementById('empX').value = opt.dataset.x;
  document.getElementById('empY').value = opt.dataset.y;
}
empSelect.addEventListener('change', syncWorkerFields);
syncWorkerFields();
</script>
</body>
</html>