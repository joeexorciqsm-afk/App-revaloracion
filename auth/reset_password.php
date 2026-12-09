<?php
/**
 * auth/reset_password.php — Restablecer contraseña con token
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

$token   = trim($_GET['token'] ?? '');
$errores = [];
$ok      = false;

if (empty($token)) {
    redirect(APP_URL . '/auth/login.php');
}

$db   = Database::getInstance();
$stmt = $db->prepare(
    'SELECT id FROM usuarios
     WHERE token_reset = :token AND token_expira > NOW() AND activo = 1
     LIMIT 1'
);
$stmt->execute([':token' => $token]);
$usuario = $stmt->fetch();

if (!$usuario) {
    $errores[] = 'El enlace es inválido o ha expirado. Solicita uno nuevo.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $usuario) {
    verifyCsrf();

    $password = $_POST['password']         ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    if (empty($password) || mb_strlen($password) < 8) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errores[] = 'Debe contener al menos una mayúscula y un número.';
    } elseif ($password !== $confirm) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        $upd  = $db->prepare(
            'UPDATE usuarios
             SET password_hash = :hash, token_reset = NULL, token_expira = NULL
             WHERE id = :id'
        );
        $upd->execute([':hash' => $hash, ':id' => $usuario['id']]);

        setFlash('success', '¡Contraseña restablecida! Ya puedes iniciar sesión.');
        redirect(APP_URL . '/auth/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nueva contraseña — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="card auth-card shadow-lg border-0">
    <div class="card-header py-4 text-center">
      <i class="bi bi-shield-lock-fill text-success fs-1"></i>
      <h4 class="mt-2 mb-0 fw-bold">Nueva contraseña</h4>
    </div>
    <div class="card-body p-4">
      <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errores as $e): ?><?= h($e) ?><br><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($usuario): ?>
      <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label for="password" class="form-label">Nueva contraseña</label>
          <input type="password" id="password" name="password" class="form-control"
                 required minlength="8" autofocus>
          <div class="form-text">Mín. 8 caracteres, una mayúscula y un número.</div>
        </div>

        <div class="mb-4">
          <label for="password_confirm" class="form-label">Confirmar contraseña</label>
          <input type="password" id="password_confirm" name="password_confirm"
                 class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
          <i class="bi bi-check-circle me-1"></i>Guardar nueva contraseña
        </button>
      </form>
      <?php else: ?>
        <div class="text-center">
          <a href="<?= APP_URL ?>/auth/recuperar.php" class="btn btn-primary">
            Solicitar nuevo enlace
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>
