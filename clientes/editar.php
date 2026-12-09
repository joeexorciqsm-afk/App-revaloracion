<?php
/**
 * clientes/editar.php — Editar un cliente existente
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$db = Database::getInstance();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    setFlash('error', 'ID de cliente inválido.');
    redirect(APP_URL . '/clientes/index.php');
}

// Cargar cliente
$stmt = $db->prepare('SELECT * FROM clientes WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    setFlash('error', 'Cliente no encontrado.');
    redirect(APP_URL . '/clientes/index.php');
}

$errores = [];
$datos   = $cliente;  // Pre-llenar con valores actuales

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    foreach (['nombre','apellido','email','telefono','empresa','direccion','ciudad','notas','estado'] as $campo) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    // ----- Validaciones -----
    if (empty($datos['nombre']))   $errores[] = 'El nombre es obligatorio.';
    if (empty($datos['apellido'])) $errores[] = 'El apellido es obligatorio.';
    if (empty($datos['email']))    $errores[] = 'El email es obligatorio.';
    elseif (!isValidEmail($datos['email'])) $errores[] = 'El email no es válido.';
    if (!in_array($datos['estado'], ['activo','inactivo'])) $datos['estado'] = 'activo';

    if (empty($errores)) {
        // Verificar email único (excluir el actual)
        $check = $db->prepare('SELECT id FROM clientes WHERE email = :email AND id != :id LIMIT 1');
        $check->execute([':email' => $datos['email'], ':id' => $id]);
        if ($check->fetch()) {
            $errores[] = 'Otro cliente ya usa ese email.';
        } else {
            $sql = 'UPDATE clientes SET
                      nombre     = :nombre,
                      apellido   = :apellido,
                      email      = :email,
                      telefono   = :telefono,
                      empresa    = :empresa,
                      direccion  = :direccion,
                      ciudad     = :ciudad,
                      notas      = :notas,
                      estado     = :estado
                    WHERE id = :id';
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':nombre'    => $datos['nombre'],
                ':apellido'  => $datos['apellido'],
                ':email'     => $datos['email'],
                ':telefono'  => $datos['telefono']  ?: null,
                ':empresa'   => $datos['empresa']   ?: null,
                ':direccion' => $datos['direccion'] ?: null,
                ':ciudad'    => $datos['ciudad']    ?: null,
                ':notas'     => $datos['notas']     ?: null,
                ':estado'    => $datos['estado'],
                ':id'        => $id,
            ]);

            setFlash('success', "Cliente <strong>{$datos['nombre']} {$datos['apellido']}</strong> actualizado correctamente.");
            redirect(APP_URL . '/clientes/ver.php?id=' . $id);
        }
    }
}

$pageTitle = 'Editar: ' . h($cliente['nombre'] . ' ' . $cliente['apellido']);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
  <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $id ?>" class="btn btn-outline-secondary btn-sm me-3">
    <i class="bi bi-arrow-left"></i>
  </a>
  <div>
    <h1 class="h3 mb-0 page-title">Editar Cliente</h1>
    <p class="text-muted mb-0 small"><?= h($cliente['nombre'] . ' ' . $cliente['apellido']) ?></p>
  </div>
</div>

<?php showFlash(); ?>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Corrige los siguientes errores:</strong><br>
    <?php foreach ($errores as $e): ?>&bull; <?= h($e) ?><br><?php endforeach; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<form method="POST" action="<?= APP_URL ?>/clientes/editar.php" novalidate class="needs-loading">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <input type="hidden" name="id" value="<?= $id ?>">

  <!-- Datos personales -->
  <div class="form-section mb-4">
    <h5 class="mb-3 fw-semibold text-primary">
      <i class="bi bi-person me-2"></i>Datos personales
    </h5>
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" class="form-control"
               value="<?= h($datos['nombre']) ?>" required maxlength="100">
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label">Apellido *</label>
        <input type="text" name="apellido" class="form-control"
               value="<?= h($datos['apellido']) ?>" required maxlength="100">
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control"
               value="<?= h($datos['email']) ?>" required>
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="tel" name="telefono" class="form-control"
               value="<?= h($datos['telefono'] ?? '') ?>" maxlength="30">
      </div>
    </div>
  </div>

  <!-- Empresa y ubicación -->
  <div class="form-section mb-4">
    <h5 class="mb-3 fw-semibold text-primary">
      <i class="bi bi-building me-2"></i>Empresa y ubicación
    </h5>
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label class="form-label">Empresa</label>
        <input type="text" name="empresa" class="form-control"
               value="<?= h($datos['empresa'] ?? '') ?>" maxlength="150">
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label">Ciudad</label>
        <input type="text" name="ciudad" class="form-control"
               value="<?= h($datos['ciudad'] ?? '') ?>" maxlength="100">
      </div>
      <div class="col-12">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control"
               value="<?= h($datos['direccion'] ?? '') ?>" maxlength="255">
      </div>
    </div>
  </div>

  <!-- Notas y estado -->
  <div class="form-section mb-4">
    <h5 class="mb-3 fw-semibold text-primary">
      <i class="bi bi-card-text me-2"></i>Notas y estado
    </h5>
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label">Notas</label>
        <textarea name="notas" class="form-control" rows="4"><?= h($datos['notas'] ?? '') ?></textarea>
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
          <option value="activo"   <?= ($datos['estado'] ?? 'activo')==='activo'   ? 'selected':'' ?>>Activo</option>
          <option value="inactivo" <?= ($datos['estado'] ?? '')==='inactivo' ? 'selected':'' ?>>Inactivo</option>
        </select>
      </div>
    </div>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-warning text-dark fw-semibold">
      <i class="bi bi-save me-1"></i>Guardar cambios
    </button>
    <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $id ?>"
       class="btn btn-outline-secondary">Cancelar</a>
  </div>
</form>

<div id="loading-overlay"><div class="spinner-border text-warning" role="status"></div></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
