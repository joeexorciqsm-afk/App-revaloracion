<?php
/**
 * auth/perfil.php — Editar perfil del usuario en sesión
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$db      = Database::getInstance();
$errores = [];

// Cargar datos actuales
$stmt = $db->prepare('SELECT id, nombre, email FROM usuarios WHERE id = :id');
$stmt->execute([':id' => currentUserId()]);
$usuario = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $nombre         = trim($_POST['nombre']           ?? '');
    $password       = $_POST['password']              ?? '';
    $passwordActual = $_POST['password_actual']       ?? '';

    if (empty($nombre)) $errores[] = 'El nombre es obligatorio.';

    if (!empty($password)) {
        // Verificar contraseña actual
        $check = $db->prepare('SELECT password_hash FROM usuarios WHERE id = :id');
        $check->execute([':id' => currentUserId()]);
        $row   = $check->fetch();
        if (!password_verify($passwordActual, $row['password_hash'])) {
            $errores[] = 'La contraseña actual no es correcta.';
        } elseif (mb_strlen($password) < 8) {
            $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
        }
    }

    if (empty($errores)) {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
            $db->prepare('UPDATE usuarios SET nombre = :nombre, password_hash = :hash WHERE id = :id')
               ->execute([':nombre' => $nombre, ':hash' => $hash, ':id' => currentUserId()]);
        } else {
            $db->prepare('UPDATE usuarios SET nombre = :nombre WHERE id = :id')
               ->execute([':nombre' => $nombre, ':id' => currentUserId()]);
        }
        $_SESSION['usuario_nombre'] = $nombre;
        setFlash('success', 'Perfil actualizado correctamente.');
        redirect(APP_URL . '/auth/perfil.php');
    }
}

$pageTitle = 'Mi Perfil';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="d-flex align-items-center mb-4">
      <i class="bi bi-person-circle fs-2 text-primary me-3"></i>
      <div>
        <h1 class="h3 mb-0 page-title">Mi Perfil</h1>
        <p class="text-muted mb-0 small">Actualiza tus datos y contraseña</p>
      </div>
    </div>

    <?php showFlash(); ?>

    <?php if (!empty($errores)): ?>
      <div class="alert alert-danger">
        <?php foreach ($errores as $e): ?><?= h($e) ?><br><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="form-section">
      <form method="POST" action="" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" name="nombre" class="form-control"
                 value="<?= h($usuario['nombre']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" value="<?= h($usuario['email']) ?>" disabled>
          <div class="form-text">El email no se puede cambiar.</div>
        </div>

        <hr>
        <h6 class="text-muted mb-3">Cambiar contraseña <small>(dejar en blanco para no cambiar)</small></h6>

        <div class="mb-3">
          <label class="form-label">Contraseña actual</label>
          <input type="password" name="password_actual" class="form-control">
        </div>
        <div class="mb-4">
          <label class="form-label">Nueva contraseña</label>
          <input type="password" id="password" name="password" class="form-control"
                 minlength="8">
        </div>

        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save me-1"></i>Guardar cambios
        </button>
        <a href="<?= APP_URL ?>/index.php" class="btn btn-outline-secondary ms-2">Cancelar</a>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
