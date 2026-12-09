<?php
/**
 * header.php — Cabecera HTML común
 * Variables esperadas: $pageTitle (string)
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = $pageTitle ?? APP_NAME;
$userNombre = currentUserName();
$userRol    = $_SESSION['usuario_rol'] ?? '';
$currentFile = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — <?= APP_NAME ?></title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Estilos propios -->
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
</head>
<body>

<!-- ====== NAVBAR ====== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold" href="<?= APP_URL ?>/index.php">
      <i class="bi bi-people-fill me-1"></i><?= APP_NAME ?>
    </a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= $currentFile === 'index.php' ? 'active' : '' ?>"
             href="<?= APP_URL ?>/index.php">
            <i class="bi bi-speedometer2 me-1"></i>Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/clientes/') !== false ? 'active' : '' ?>"
             href="<?= APP_URL ?>/clientes/index.php">
            <i class="bi bi-person-lines-fill me-1"></i>Clientes
          </a>
        </li>
        <?php if ($userRol === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link" href="<?= APP_URL ?>/auth/usuarios.php">
            <i class="bi bi-shield-lock me-1"></i>Usuarios
          </a>
        </li>
        <?php endif; ?>
      </ul>

      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-1"
             href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-5"></i>
            <span class="d-none d-md-inline"><?= h($userNombre) ?></span>
            <?php if ($userRol === 'admin'): ?>
              <span class="badge bg-warning text-dark ms-1">Admin</span>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="<?= APP_URL ?>/auth/perfil.php">
                <i class="bi bi-person me-2"></i>Mi perfil
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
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
<!-- /NAVBAR -->

<div class="container-fluid px-4 py-3">
