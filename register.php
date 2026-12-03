<?php
require_once __DIR__ . '/bootstrap.php';
if (is_logged()) {
    header('Location: visualization.php');
    exit;
}

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nazwisko = trim((string)($_POST['nazwisko'] ?? ''));
    $haslo = (string)($_POST['haslo'] ?? '');
    $haslo2 = (string)($_POST['haslo2'] ?? '');
    $x = max(0, min(920, (float)($_POST['x'] ?? 200)));
    $y = max(0, min(520, (float)($_POST['y'] ?? 220)));

    if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $nazwisko)) {
        $error = 'Login ma zawierać od 3 do 50 liter, cyfr lub znaków ._-';
    } elseif (strlen($haslo) < 4) {
        $error = 'Hasło musi mieć co najmniej 4 znaki.';
    } elseif ($haslo !== $haslo2) {
        $error = 'Hasła nie są identyczne.';
    } else {
        $foto = 'default.png';
        if (!empty($_FILES['foto']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                $foto = 'employee-' . bin2hex(random_bytes(8)) . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/avatars/' . $foto);
                @chmod(__DIR__ . '/avatars/' . $foto, 0644);
            }
        }

        $planRow = $db->query('SELECT idpod FROM podklad ORDER BY idpod ASC LIMIT 1')->fetch_assoc();
        $defaultPlanId = $planRow ? (int)$planRow['idpod'] : null;

        $hash = password_hash($haslo, PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO pracownik (nazwisko, haslo, role, stan, idpod, X_pracownika, Y_pracownika, nazwa_pliku_fotki_pracownika) VALUES (?, ?, \'pracownik\', 1, ?, ?, ?, ?)');
        $stmt->bind_param('ssidds', $nazwisko, $hash, $defaultPlanId, $x, $y, $foto);

        try {
            $stmt->execute();
            $success = 'Konto zostało utworzone. Możesz się teraz zalogować.';
        } catch (mysqli_sql_exception $e) {
            $error = 'Taki login już istnieje.';
        }
    }
}
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Rejestracja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
<main class="container py-5">
  <div class="col-lg-7 mx-auto">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h3">Rejestracja pracownika</h1>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Login</label>
              <input class="form-control" name="nazwisko" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Hasło</label>
              <input class="form-control" type="password" name="haslo" id="pass" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Powtórz hasło</label>
              <input class="form-control" type="password" name="haslo2" id="pass2" required>
              <div id="passwordMatchMsg" class="form-text mt-1"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Pozycja X</label>
              <input class="form-control" type="number" min="0" max="920" name="x" value="200">
            </div>
            <div class="col-md-6">
              <label class="form-label">Pozycja Y</label>
              <input class="form-control" type="number" min="0" max="520" name="y" value="220">
            </div>
            <div class="col-12">
              <label class="form-label">Zdjęcie pracownika</label>
              <input class="form-control" type="file" name="foto" accept="image/jpeg,image/png,image/gif,image/webp">
            </div>
            <div class="col-12">
              <button class="btn btn-primary" id="submitBtn">Zarejestruj</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function checkPasswords() {
  const pass = document.getElementById('pass').value;
  const pass2 = document.getElementById('pass2').value;
  const msg = document.getElementById('passwordMatchMsg');
  const btn = document.getElementById('submitBtn');
  if (pass === '' && pass2 === '') { msg.textContent = ''; btn.disabled = false; return; }
  if (pass !== '' && pass2 === '') { msg.textContent = 'Wpisz hasło ponownie.'; msg.className = 'form-text text-muted'; btn.disabled = true; return; }
  if (pass === pass2) { msg.textContent = '✅ Hasła są identyczne'; msg.className = 'form-text text-success fw-bold'; btn.disabled = false; }
  else { msg.textContent = '❌ Hasła się nie zgadzają'; msg.className = 'form-text text-danger fw-bold'; btn.disabled = true; }
}
document.getElementById('pass').addEventListener('input', checkPasswords);
document.getElementById('pass2').addEventListener('input', checkPasswords);
</script>
</body>
</html>