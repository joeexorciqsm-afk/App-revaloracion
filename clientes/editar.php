<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

if (!isAdmin()) {
    setFlash('error', 'Solo los administradores pueden editar clientes.');
    redirect(APP_URL . '/clientes/index.php');
}

$db = Database::getInstance();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('error', 'ID inválido.');
    redirect(APP_URL . '/clientes/index.php');
}

$stmt = $db->prepare('SELECT * FROM clientes WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    setFlash('error', 'Cliente no encontrado.');
    redirect(APP_URL . '/clientes/index.php');
}

$errores = [];
$datos   = $cliente;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $campos = ['nombre','apellido','email','telefono','empresa','direccion',
               'ciudad','notas','problema','fecha_entrega','fecha_recogida','estado'];
    foreach ($campos as $campo) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    if (empty($datos['nombre']))   $errores[] = 'El nombre es obligatorio.';
    if (empty($datos['apellido'])) $errores[] = 'El apellido es obligatorio.';
    if (empty($datos['email']))    $errores[] = 'El email es obligatorio.';
    elseif (!isValidEmail($datos['email'])) $errores[] = 'El email no es válido.';
    if (!in_array($datos['estado'], ['activo','inactivo'])) $datos['estado'] = 'activo';

    if (empty($errores)) {
        $check = $db->prepare('SELECT id FROM clientes WHERE email = :email AND id != :id LIMIT 1');
        $check->execute([':email' => $datos['email'], ':id' => $id]);
        if ($check->fetch()) {
            $errores[] = 'Otro cliente ya usa ese email.';
        } else {
            $db->prepare(
                'UPDATE clientes SET
                   nombre=:nombre, apellido=:apellido, email=:email, telefono=:telefono,
                   empresa=:empresa, direccion=:direccion, ciudad=:ciudad, notas=:notas,
                   problema=:problema, fecha_entrega=:fecha_entrega,
                   fecha_recogida=:fecha_recogida, estado=:estado
                 WHERE id=:id'
            )->execute([
                ':nombre'         => $datos['nombre'],
                ':apellido'       => $datos['apellido'],
                ':email'          => $datos['email'],
                ':telefono'       => $datos['telefono']       ?: null,
                ':empresa'        => $datos['empresa']        ?: null,
                ':direccion'      => $datos['direccion']      ?: null,
                ':ciudad'         => $datos['ciudad']         ?: null,
                ':notas'          => $datos['notas']          ?: null,
                ':problema'       => $datos['problema']       ?: null,
                ':fecha_entrega'  => $datos['fecha_entrega']  ?: null,
                ':fecha_recogida' => $datos['fecha_recogida'] ?: null,
                ':estado'         => $datos['estado'],
                ':id'             => $id,
            ]);

            setFlash('success', 'Cliente actualizado correctamente.');
            redirect(APP_URL . '/clientes/ver.php?id=' . $id);
        }
    }
}

$fe = $datos['fecha_entrega']  ? date('Y-m-d\TH:i', strtotime($datos['fecha_entrega']))  : '';
$fr = $datos['fecha_recogida'] ? date('Y-m-d\TH:i', strtotime($datos['fecha_recogida'])) : '';

$pageTitle = 'Editar Cliente';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center mb-4 gap-3">
  <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $id ?>" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i>
  </a>
  <div>
    <h1 class="page-title mb-0">Editar Cliente</h1>
    <p class="text-muted mb-0" style="font-size:.8rem;"><?= h($cliente['nombre'] . ' ' . $cliente['apellido']) ?></p>
  </div>
</div>

<?php showFlash(); ?>

<?php if (!empty($errores)): ?>
<div class="alert alert-danger mb-3">
  <?php foreach ($errores as $e): ?><div>· <?= h($e) ?></div><?php endforeach; ?>
</div>
<?php endif; ?>

<form method="POST" action="<?= APP_URL ?>/clientes/editar.php" novalidate class="needs-loading">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <input type="hidden" name="id" value="<?= $id ?>">

  <div class="row g-3">
    <div class="col-lg-8">

      <div class="form-section mb-3">
        <h5><i class="bi bi-person me-2"></i>Datos personales</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="<?= h($datos['nombre']) ?>" required maxlength="100">
          </div>
          <div class="col-md-6">
            <label class="form-label">Apellido *</label>
            <input type="text" name="apellido" class="form-control" value="<?= h($datos['apellido']) ?>" required maxlength="100">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="<?= h($datos['email']) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="tel" name="telefono" class="form-control" value="<?= h($datos['telefono'] ?? '') ?>" maxlength="30">
          </div>
          <div class="col-md-6">
            <label class="form-label">Empresa</label>
            <input type="text" name="empresa" class="form-control" value="<?= h($datos['empresa'] ?? '') ?>" maxlength="150">
          </div>
          <div class="col-md-6">
            <label class="form-label">Ciudad</label>
            <input type="text" name="ciudad" class="form-control" value="<?= h($datos['ciudad'] ?? '') ?>" maxlength="100">
          </div>
          <div class="col-12">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="<?= h($datos['direccion'] ?? '') ?>" maxlength="255">
          </div>
        </div>
      </div>

      <div class="form-section mb-3">
        <h5><i class="bi bi-wrench me-2"></i>Reparación</h5>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">Problema del equipo</label>
            <textarea name="problema" class="form-control" rows="3"><?= h($datos['problema'] ?? '') ?></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Fecha y hora de entrega</label>
            <input type="datetime-local" name="fecha_entrega" class="form-control" value="<?= h($fe) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Fecha y hora de recogida</label>
            <input type="datetime-local" name="fecha_recogida" class="form-control" value="<?= h($fr) ?>">
          </div>
        </div>
      </div>

      <div class="form-section mb-3">
        <h5><i class="bi bi-card-text me-2"></i>Notas adicionales</h5>
        <div class="row g-3">
          <div class="col-12">
            <textarea name="notas" class="form-control" rows="3"><?= h($datos['notas'] ?? '') ?></textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
              <option value="activo"   <?= ($datos['estado']==='activo')   ? 'selected':'' ?>>Activo</option>
              <option value="inactivo" <?= ($datos['estado']==='inactivo') ? 'selected':'' ?>>Inactivo</option>
            </select>
          </div>
        </div>
      </div>

    </div>

    <div class="col-lg-4">
      <div class="form-section">
        <h5><i class="bi bi-floppy me-2"></i>Guardar</h5>
        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check me-1"></i>Guardar cambios
          </button>
          <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $id ?>" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </div>
    </div>
  </div>
</form>

<div id="loading-overlay"><div class="spinner-border" style="color:var(--color-accent);"></div></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
