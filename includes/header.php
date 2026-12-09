<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = $pageTitle ?? APP_NAME;
$userNombre = currentUserName();
$userRol    = $_SESSION['usuario_rol'] ?? '';
$currentUri = $_SERVER['PHP_SELF'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= APP_URL ?>/index.php">
      <i class="bi bi-wrench-adjustable me-2"></i><?= APP_NAME ?>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <i class="bi bi-list text-white fs-5"></i>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3 gap-1">
        <li class="nav-item">
          <a class="nav-link <?= basename($currentUri) === 'index.php' && strpos($currentUri, '/clientes/') === false ? 'active' : '' ?>"
             href="<?= APP_URL ?>/index.php">
            <i class="bi bi-grid me-1"></i>Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= strpos($currentUri, '/clientes/') !== false ? 'active' : '' ?>"
             href="<?= APP_URL ?>/clientes/index.php">
            <i class="bi bi-people me-1"></i>Clientes
          </a>
        </li>
        <?php if ($userRol === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link <?= strpos($currentUri, '/auth/usuarios') !== false ? 'active' : '' ?>"
             href="<?= APP_URL ?>/auth/usuarios.php">
            <i class="bi bi-shield me-1"></i>Usuarios
          </a>
        </li>
        <?php endif; ?>
      </ul>

      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i>
            <span class="d-none d-md-inline"><?= h($userNombre) ?></span>
            <?php if ($userRol === 'admin'): ?>
              <span style="font-size:.7rem;background:var(--color-highlight);color:#fff;padding:.1rem .4rem;border-radius:3px;font-weight:600;">ADMIN</span>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="<?= APP_URL ?>/auth/perfil.php">
                <i class="bi bi-person me-2 text-muted"></i>Mi perfil
              </a>
            </li>
            <li><hr class="dropdown-divider my-1"></li>
            <li>
              <a class="dropdown-item text-danger" href="<?= APP_URL ?>/auth/logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid px-4 py-3">
