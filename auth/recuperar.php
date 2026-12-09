<?php
/**
 * auth/recuperar.php — Solicitud de recuperación de contraseña
 * En un entorno real se enviaría un email; aquí simulamos el flujo
 * mostrando el token directamente (demo sin servidor de correo).
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

$errores  = [];
$mensaje  = '';
$email    = '';
$demoToken = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $errores[] = 'El email es obligatorio.';
    } elseif (!isValidEmail($email)) {
        $errores[] = 'El email no tiene un formato válido.';
    }

    if (empty($errores)) {
        $db   = Database::getInstance();
        $stmt = $db->prepare('SELECT id FROM usuarios WHERE email = :email AND activo = 1 LIMIT 1');
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        // No revelamos si el email existe (seguridad)
        $mensaje = 'Si ese email está registrado, recibirás las instrucciones para restablecer tu contraseña.';

        if ($usuario) {
            $token   = bin2hex(random_bytes(32));
            $expira  = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $upd = $db->prepare(
                'UPDATE usuarios SET token_reset = :token, token_expira = :expira WHERE id = :id'
            );
            $upd->execute([
                ':token'  => $token,
                ':expira' => $expira,
                ':id'     => $usuario['id'],
            ]);

            // En DEMO: mostramos el enlace directamente
            $demoToken = APP_URL . '/auth/reset_password.php?token=' . $token;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar contraseña — <?= APP_NAME ?></title>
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
      <i class="bi bi-key-fill text-warning fs-1"></i>
      <h4 class="mt-2 mb-0 fw-bold">Recuperar contraseña</h4>
      <p class="text-muted small mb-0">Ingresa tu email para recibir instrucciones</p>
    </div>
    <div class="card-body p-4">

      <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errores as $e): ?><?= h($e) ?><br><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($mensaje): ?>
        <div class="alert alert-success">
          <i class="bi bi-check-circle me-2"></i><?= h($mensaje) ?>
        </div>
        <?php if ($demoToken): ?>
          <div class="alert alert-warning small">
            <strong>Demo (sin servidor de correo):</strong><br>
            <a href="<?= h($demoToken) ?>">Haz clic aquí para restablecer tu contraseña</a>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <form method="POST" action="" novalidate>
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

          <div class="mb-4">
            <label for="email" class="form-label">Email registrado</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="<?= h($email) ?>" required autofocus>
          </div>

          <button type="submit" class="btn btn-warning w-100 py-2 fw-semibold text-dark">
            <i class="bi bi-send me-1"></i>Enviar instrucciones
          </button>
        </form>
      <?php endif; ?>
    </div>
    <div class="card-footer text-center py-3">
      <a href="<?= APP_URL ?>/auth/login.php" class="small">
        <i class="bi bi-arrow-left me-1"></i>Volver al inicio de sesión
      </a>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
