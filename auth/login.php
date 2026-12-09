<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

if (!empty($_SESSION['usuario_id'])) {
    redirect(APP_URL . '/index.php');
}

$errores = [];
$email   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email))             $errores[] = 'El email es obligatorio.';
    elseif (!isValidEmail($email)) $errores[] = 'Formato de email inválido.';
    if (empty($password))          $errores[] = 'La contraseña es obligatoria.';

    if (empty($errores)) {
        $db   = Database::getInstance();
        $stmt = $db->prepare('SELECT id, nombre, email, password_hash, rol, activo FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && $usuario['activo'] && password_verify($password, $usuario['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email']  = $usuario['email'];
            $_SESSION['usuario_rol']    = $usuario['rol'];
            setFlash('success', 'Bienvenido, ' . $usuario['nombre'] . '.');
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
  <title>Acceso — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="card auth-card">
    <div class="card-header">
      <i class="bi bi-wrench-adjustable" style="font-size:1.8rem;color:var(--color-highlight);"></i>
      <h4 class="mt-2 mb-1"><?= APP_NAME ?></h4>
      <p>Sistema de gestión de reparaciones</p>
    </div>
    <div class="card-body p-4">

      <?php if (!empty($errores)): ?>
      <div class="alert alert-danger mb-3">
        <?php foreach ($errores as $e): ?><div><?= h($e) ?></div><?php endforeach; ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control"
                 value="<?= h($email) ?>" required autofocus placeholder="correo@ejemplo.com">
        </div>

        <div class="mb-1">
          <label for="password" class="form-label d-flex justify-content-between">
            Contraseña
            <a href="<?= APP_URL ?>/auth/recuperar.php" style="font-size:.78rem;color:var(--color-muted);">¿Olvidaste tu contraseña?</a>
          </label>
          <div class="input-group">
            <input type="password" id="password" name="password"
                   class="form-control" placeholder="••••••••" required>
            <button class="btn btn-outline-secondary" type="button" id="togglePass">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-4" style="padding:.6rem;">
          Iniciar sesión
        </button>
      </form>
    </div>
    <div class="card-footer">
      ¿No tienes cuenta?
      <a href="<?= APP_URL ?>/auth/registro.php" style="font-weight:600;">Regístrate</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById('togglePass').addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon  = this.querySelector('i');
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
  });
</script>
</body>
</html>
