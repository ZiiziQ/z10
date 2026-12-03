<?php
require_once __DIR__ . '/bootstrap.php';
if (!is_logged()) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inwentaryzacja IT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>
<main class="container py-5">
  <div class="row align-items-center g-4">
    <div class="col-lg-6">
      <h1 class="display-5 fw-bold mb-3">Zarządzaj wyposażeniem firmy</h1>
      <p class="lead text-muted mb-4">Rejestruj sprzęt, wskazuj jego położenie na rzucie budynku i monitoruj statusy pracowników.</p>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary btn-lg" href="visualization.php">Otwórz wizualizację</a>
        <a class="btn btn-outline-primary btn-lg" href="assets.php">Przeglądaj środki</a>
        <a class="btn btn-outline-secondary btn-lg" href="media.php">Filmy ArchiCAD</a>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h2 class="h5 mb-3">Projekt obejmuje</h2>
          <ul class="mb-0">
            <li>role: administrator i pracownik (dostęp po zalogowaniu),</li>
            <li>podkłady i współrzędne X/Y dla sprzętu oraz pracowników,</li>
            <li>tradycyjną tabelę oraz mapę ikon z aktualizacją na żywo,</li>
            <li>statusy pracowników i filmy ArchiCAD.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>