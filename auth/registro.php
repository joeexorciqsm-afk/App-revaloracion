<?php
/**
 * auth/registro.php — Registro de nuevos usuarios
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

if (!empty($_SESSION['usuario_id'])) {
    redirect(APP_URL . '/index.php');
}

$errores = [];
$datos   = ['nombre' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $nombre   = trim($_POST['nombre']           ?? '');
    $email    = trim($_POST['email']            ?? '');
    $password = $_POST['password']              ?? '';
    $confirm  = $_POST['password_confirm']      ?? '';

    $datos = compact('nombre', 'email');

    // ----- Validaciones -----
    if (empty($nombre)) {
        $errores[] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($nombre) < 2) {
        $errores[] = 'El nombre debe tener al menos 2 caracteres.';
    }

    if (empty($email)) {
        $errores[] = 'El email es obligatorio.';
    } elseif (!isValidEmail($email)) {
        $errores[] = 'El email no tiene un formato válido.';
    }

    if (empty($password)) {
        $errores[] = 'La contraseña es obligatoria.';
    } elseif (mb_strlen($password) < 8) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errores[] = 'La contraseña debe contener al menos una mayúscula y un número.';
    }

    if ($password !== $confirm) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    if (empty($errores)) {
        $db   = Database::getInstance();

        // Verificar si el email ya existe
        $check = $db->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $errores[] = 'Ese email ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
            $ins  = $db->prepare(
                'INSERT INTO usuarios (nombre, email, password_hash, rol)
                 VALUES (:nombre, :email, :hash, "usuario")'
            );
            $ins->execute([
                ':nombre' => $nombre,
                ':email'  => $email,
                ':hash'   => $hash,
            ]);

            setFlash('success', 'Cuenta creada correctamente. ¡Ya puedes iniciar sesión!');
            redirect(APP_URL . '/auth/login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro — <?= APP_NAME ?></title>
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="card auth-card shadow-lg border-0">
    <div class="card-header py-4 text-center">
      <i class="bi bi-person-plus-fill text-primary fs-1"></i>
      <h4 class="mt-2 mb-0 fw-bold">Crear cuenta</h4>
      <p class="text-muted small mb-0"><?= APP_NAME ?></p>
    </div>
    <div class="card-body p-4">

      <?php if (!empty($errores)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <?php foreach ($errores as $e): ?>
            <?= h($e) ?><br>
          <?php endforeach; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre completo</label>
          <input type="text" id="nombre" name="nombre" class="form-control"
                 value="<?= h($datos['nombre']) ?>" required autofocus>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control"
                 value="<?= h($datos['email']) ?>" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Contraseña</label>
          <input type="password" id="password" name="password" class="form-control"
                 required minlength="8" placeholder="Mín. 8 caracteres, 1 mayúscula, 1 número">
          <div class="form-text">Al menos 8 caracteres, una mayúscula y un número.</div>
        </div>

        <div class="mb-4">
          <label for="password_confirm" class="form-label">Confirmar contraseña</label>
          <input type="password" id="password_confirm" name="password_confirm"
                 class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
          <i class="bi bi-person-check me-1"></i>Crear cuenta
        </button>
      </form>
    </div>
    <div class="card-footer text-center py-3">
      <span class="text-muted small">¿Ya tienes cuenta?</span>
      <a href="<?= APP_URL ?>/auth/login.php" class="ms-1 small fw-semibold">
        Inicia sesión
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>
