<?php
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

    $nombre   = trim($_POST['nombre']          ?? '');
    $email    = trim($_POST['email']           ?? '');
    $password = $_POST['password']             ?? '';
    $confirm  = $_POST['password_confirm']     ?? '';

    $datos = compact('nombre', 'email');

    if (empty($nombre) || mb_strlen($nombre) < 2) $errores[] = 'El nombre debe tener al menos 2 caracteres.';
    if (empty($email))                             $errores[] = 'El email es obligatorio.';
    elseif (!isValidEmail($email))                 $errores[] = 'El email no tiene un formato válido.';
    if (empty($password) || mb_strlen($password) < 8) $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password))
        $errores[] = 'La contraseña debe contener al menos una mayúscula y un número.';
    if ($password !== $confirm) $errores[] = 'Las contraseñas no coinciden.';

    if (empty($errores)) {
        $db    = Database::getInstance();
        $check = $db->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $errores[] = 'Ese email ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
            $db->prepare('INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:nombre, :email, :hash, "admin")')
               ->execute([':nombre' => $nombre, ':email' => $email, ':hash' => $hash]);

            setFlash('success', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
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
      <p>Crear cuenta de administrador</p>
    </div>
    <div class="card-body p-4">

      <?php if (!empty($errores)): ?>
      <div class="alert alert-danger mb-3">
        <?php foreach ($errores as $e): ?><div>· <?= h($e) ?></div><?php endforeach; ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label class="form-label">Nombre completo</label>
          <input type="text" name="nombre" class="form-control"
                 value="<?= h($datos['nombre']) ?>" required autofocus>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"
                 value="<?= h($datos['email']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control"
                 required minlength="8" placeholder="Mín. 8 caracteres, 1 mayúscula, 1 número">
        </div>

        <div class="mb-4">
          <label class="form-label">Confirmar contraseña</label>
          <input type="password" id="password_confirm" name="password_confirm"
                 class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100" style="padding:.6rem;">
          Crear cuenta
        </button>
      </form>
    </div>
    <div class="card-footer">
      ¿Ya tienes cuenta?
      <a href="<?= APP_URL ?>/auth/login.php" style="font-weight:600;">Inicia sesión</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>
