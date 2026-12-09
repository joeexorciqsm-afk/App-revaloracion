<?php
/**
 * auth/login.php — Inicio de sesión
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

// Si ya está autenticado, redirigir al dashboard
if (!empty($_SESSION['usuario_id'])) {
    redirect(APP_URL . '/index.php');
}

$errores = [];
$email   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar CSRF
    verifyCsrf();

    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // ----- Validaciones básicas -----
    if (empty($email)) {
        $errores[] = 'El email es obligatorio.';
    } elseif (!isValidEmail($email)) {
        $errores[] = 'El email no tiene un formato válido.';
    }
    if (empty($password)) {
        $errores[] = 'La contraseña es obligatoria.';
    }

    if (empty($errores)) {
        $db  = Database::getInstance();
        $sql = 'SELECT id, nombre, email, password_hash, rol, activo
                FROM usuarios WHERE email = :email LIMIT 1';
        $stmt = $db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && $usuario['activo'] && password_verify($password, $usuario['password_hash'])) {
            // Regenerar ID de sesión para prevenir session fixation
            session_regenerate_id(true);

            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email']  = $usuario['email'];
            $_SESSION['usuario_rol']    = $usuario['rol'];

            setFlash('success', '¡Bienvenido, ' . $usuario['nombre'] . '!');
            redirect(APP_URL . '/index.php');
        } else {
            $errores[] = 'Email o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión — <?= APP_NAME ?></title>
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
      <i class="bi bi-people-fill text-primary fs-1"></i>
      <h4 class="mt-2 mb-0 fw-bold"><?= APP_NAME ?></h4>
      <p class="text-muted small mb-0">Gestión de Clientes</p>
    </div>
    <div class="card-body p-4">
      <h5 class="mb-3 fw-semibold">Iniciar sesión</h5>

      <?php if (!empty($errores)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <?= h(implode('<br>', $errores)) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" id="email" name="email"
                   class="form-control" placeholder="correo@ejemplo.com"
                   value="<?= h($email) ?>" required autofocus>
          </div>
        </div>

        <div class="mb-4">
          <label for="password" class="form-label d-flex justify-content-between">
            Contraseña
            <a href="<?= APP_URL ?>/auth/recuperar.php" class="small">
              ¿Olvidaste tu contraseña?
            </a>
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" id="password" name="password"
                   class="form-control" placeholder="••••••••" required>
            <button class="btn btn-outline-secondary" type="button" id="togglePass">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
          <i class="bi bi-box-arrow-in-right me-1"></i>Entrar
        </button>
      </form>
    </div>
    <div class="card-footer text-center py-3">
      <span class="text-muted small">¿No tienes cuenta?</span>
      <a href="<?= APP_URL ?>/auth/registro.php" class="ms-1 small fw-semibold">
        Regístrate
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Toggle mostrar/ocultar contraseña
  document.getElementById('togglePass').addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon  = this.querySelector('i');
    if (input.type === 'password') {
      input.type = 'text';
      icon.className = 'bi bi-eye-slash';
    } else {
      input.type = 'password';
      icon.className = 'bi bi-eye';
    }
  });
</script>
</body>
</html>
