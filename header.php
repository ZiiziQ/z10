<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid px-lg-5">
    <a class="navbar-brand fw-bold" href="<?= is_logged() ? 'index.php' : 'login.php' ?>">Inwentaryzacja IT</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <?php if (is_logged()): ?>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="visualization.php">Mapa</a></li>
          <li class="nav-item"><a class="nav-link" href="assets.php">Tabela środków</a></li>
          <li class="nav-item"><a class="nav-link" href="media.php">Filmy ArchiCAD</a></li>
          <li class="nav-item"><a class="nav-link" href="employee.php">Statusy pracowników</a></li>
          <li class="nav-item"><a class="nav-link" href="asset_edit.php">Dodaj środek</a></li>
          <?php if (user()['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="admin.php">Administracja</a></li>
          <?php endif; ?>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <span class="text-white-50 small"><?= e(user()['nazwisko']) ?> (<?= e(user()['role']) ?>)</span>
          <a class="btn btn-outline-light btn-sm" href="logout.php">Wyloguj</a>
        </div>
      <?php else: ?>
        <div class="ms-auto d-flex gap-2">
          <a class="btn btn-light btn-sm" href="login.php">Zaloguj</a>
          <a class="btn btn-outline-light btn-sm" href="register.php">Rejestracja</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>