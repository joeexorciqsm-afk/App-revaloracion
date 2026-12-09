<?php
/**
 * auth/usuarios.php — Gestión de usuarios (solo Admin)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

if (!isAdmin()) {
    setFlash('error', 'No tienes permisos para acceder a esta sección.');
    redirect(APP_URL . '/index.php');
}

$db      = Database::getInstance();
$errores = [];

// ----- Acciones POST -----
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

    if ($accion === 'cambiar_rol') {
        $uid  = (int) ($_POST['uid'] ?? 0);
        $rol  = in_array($_POST['rol'] ?? '', ['admin','usuario']) ? $_POST['rol'] : 'usuario';
        if ($uid !== currentUserId() && $uid > 0) {
            $db->prepare('UPDATE usuarios SET rol = :rol WHERE id = :id')
               ->execute([':rol' => $rol, ':id' => $uid]);
            setFlash('success', 'Rol actualizado.');
        } else {
            setFlash('warning', 'No puedes cambiar tu propio rol.');
        }
        redirect(APP_URL . '/auth/usuarios.php');
    }
}

$usuarios = $db->query(
    'SELECT id, nombre, email, rol, activo, fecha_registro FROM usuarios ORDER BY fecha_registro DESC'
)->fetchAll();

$pageTitle = 'Gestión de Usuarios';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
  <i class="bi bi-shield-lock text-primary fs-2 me-3"></i>
  <div>
    <h1 class="h3 mb-0 page-title">Usuarios</h1>
    <p class="text-muted mb-0 small">Gestión de acceso (solo administradores)</p>
  </div>
</div>

<?php showFlash(); ?>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover table-clientes mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Rol</th>
          <th>Estado</th>
          <th>Registrado</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td class="fw-semibold">
            <?= h($u['nombre']) ?>
            <?php if ($u['id'] === currentUserId()): ?>
              <span class="badge bg-info ms-1 small">Tú</span>
            <?php endif; ?>
          </td>
          <td class="text-muted small"><?= h($u['email']) ?></td>
          <td>
            <span class="badge <?= $u['rol']==='admin' ? 'bg-warning text-dark':'bg-secondary' ?>">
              <?= ucfirst(h($u['rol'])) ?>
            </span>
          </td>
          <td>
            <span class="badge <?= $u['activo'] ? 'bg-success':'bg-danger' ?>">
              <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
            </span>
          </td>
          <td class="text-muted small"><?= fechaLegible($u['fecha_registro']) ?></td>
          <td class="text-center">
            <?php if ($u['id'] !== currentUserId()): ?>
            <div class="d-flex gap-1 justify-content-center">
              <!-- Toggle activo -->
              <form method="POST" action="" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="accion" value="toggle_activo">
                <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-sm <?= $u['activo'] ? 'btn-outline-danger':'btn-outline-success' ?> btn-action">
                  <i class="bi bi-<?= $u['activo'] ? 'x-circle':'check-circle' ?>"></i>
                </button>
              </form>
              <!-- Cambiar rol -->
              <form method="POST" action="" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="accion" value="cambiar_rol">
                <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                <input type="hidden" name="rol" value="<?= $u['rol']==='admin' ? 'usuario':'admin' ?>">
                <button type="submit" class="btn btn-sm btn-outline-warning btn-action"
                        data-bs-toggle="tooltip"
                        title="Cambiar a <?= $u['rol']==='admin' ? 'usuario':'admin' ?>">
                  <i class="bi bi-arrow-left-right"></i>
                </button>
              </form>
            </div>
            <?php else: ?>
              <span class="text-muted small">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
