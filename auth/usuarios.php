<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

if (!isAdmin()) {
    setFlash('error', 'No tienes permisos para acceder a esta sección.');
    redirect(APP_URL . '/index.php');
}

$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'toggle_activo') {
        $uid = (int) ($_POST['uid'] ?? 0);
        if ($uid !== currentUserId() && $uid > 0) {
            $db->prepare('UPDATE usuarios SET activo = NOT activo WHERE id = :id')
               ->execute([':id' => $uid]);
            setFlash('success', 'Estado del usuario actualizado.');
        } else {
            setFlash('warning', 'No puedes desactivar tu propia cuenta.');
        }
        redirect(APP_URL . '/auth/usuarios.php');
    }

    if ($accion === 'eliminar') {
        $uid = (int) ($_POST['uid'] ?? 0);
        if ($uid !== currentUserId() && $uid > 0) {
            $db->prepare('DELETE FROM usuarios WHERE id = :id')->execute([':id' => $uid]);
            setFlash('success', 'Usuario eliminado.');
        } else {
            setFlash('warning', 'No puedes eliminar tu propia cuenta.');
        }
        redirect(APP_URL . '/auth/usuarios.php');
    }
}

$usuarios = $db->query(
    'SELECT id, nombre, email, rol, activo, fecha_registro FROM usuarios ORDER BY fecha_registro DESC'
)->fetchAll();

$pageTitle = 'Usuarios';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="page-title mb-0">Usuarios</h1>
    <p class="text-muted mb-0" style="font-size:.8rem;">Solo administradores</p>
  </div>
  <a href="<?= APP_URL ?>/auth/registro.php" class="btn btn-primary">
    <i class="bi bi-plus me-1"></i>Nuevo usuario
  </a>
</div>

<?php showFlash(); ?>

<div class="card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Estado</th>
          <th>Registrado</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
          <td class="text-muted"><?= $u['id'] ?></td>
          <td class="fw-semibold">
            <?= h($u['nombre']) ?>
            <?php if ($u['id'] === currentUserId()): ?>
              <span style="font-size:.7rem;background:var(--color-highlight);color:#fff;padding:.1rem .4rem;border-radius:3px;font-weight:600;margin-left:.3rem;">TÚ</span>
            <?php endif; ?>
          </td>
          <td class="text-muted" style="font-size:.82rem;"><?= h($u['email']) ?></td>
          <td>
            <span class="<?= $u['activo'] ? 'badge-activo' : 'badge-inactivo' ?>">
              <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
            </span>
          </td>
          <td class="text-muted" style="font-size:.8rem;"><?= fechaLegible($u['fecha_registro']) ?></td>
          <td class="text-center">
            <?php if ($u['id'] !== currentUserId()): ?>
            <div class="d-flex gap-1 justify-content-center">
              <form method="POST" action="" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="accion" value="toggle_activo">
                <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-secondary"
                        style="<?= $u['activo'] ? 'color:var(--color-danger);' : 'color:var(--color-success);' ?>"
                        title="<?= $u['activo'] ? 'Desactivar' : 'Activar' ?>">
                  <i class="bi bi-<?= $u['activo'] ? 'x-circle' : 'check-circle' ?>"></i>
                </button>
              </form>
              <form method="POST" action="" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-secondary"
                        style="color:var(--color-danger);"
                        data-confirm="¿Eliminar al usuario <?= h($u['nombre']) ?>?">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
            <?php else: ?>
              <span class="text-muted">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
