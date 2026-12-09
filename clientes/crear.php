<?php
/**
 * clientes/crear.php — Formulario para crear un nuevo cliente
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$errores = [];
$datos   = [
    'nombre'    => '', 'apellido'  => '', 'email'    => '',
    'telefono'  => '', 'empresa'   => '', 'direccion'=> '',
    'ciudad'    => '', 'notas'     => '', 'estado'   => 'activo',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    // Limpiar y capturar inputs
    foreach (['nombre','apellido','email','telefono','empresa','direccion','ciudad','notas','estado'] as $campo) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    // ----- Validaciones -----
    if (empty($datos['nombre']))   $errores[] = 'El nombre es obligatorio.';
    if (empty($datos['apellido'])) $errores[] = 'El apellido es obligatorio.';
    if (empty($datos['email']))    $errores[] = 'El email es obligatorio.';
    elseif (!isValidEmail($datos['email'])) $errores[] = 'El email no es válido.';
    if (!in_array($datos['estado'], ['activo','inactivo'])) $datos['estado'] = 'activo';

    if (mb_strlen($datos['nombre']) > 100)    $errores[] = 'Nombre: máx. 100 caracteres.';
    if (mb_strlen($datos['apellido']) > 100)  $errores[] = 'Apellido: máx. 100 caracteres.';
    if (mb_strlen($datos['telefono']) > 30)   $errores[] = 'Teléfono: máx. 30 caracteres.';

    if (empty($errores)) {
        $db = Database::getInstance();

        // Verificar email único
        $check = $db->prepare('SELECT id FROM clientes WHERE email = :email LIMIT 1');
        $check->execute([':email' => $datos['email']]);
        if ($check->fetch()) {
            $errores[] = 'Ya existe un cliente con ese email.';
        } else {
            $sql = 'INSERT INTO clientes
                      (nombre, apellido, email, telefono, empresa, direccion, ciudad, notas, estado, creado_por)
                    VALUES
                      (:nombre, :apellido, :email, :telefono, :empresa, :direccion, :ciudad, :notas, :estado, :creado_por)';
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':nombre'     => $datos['nombre'],
                ':apellido'   => $datos['apellido'],
                ':email'      => $datos['email'],
                ':telefono'   => $datos['telefono']  ?: null,
                ':empresa'    => $datos['empresa']   ?: null,
                ':direccion'  => $datos['direccion'] ?: null,
                ':ciudad'     => $datos['ciudad']    ?: null,
                ':notas'      => $datos['notas']     ?: null,
                ':estado'     => $datos['estado'],
                ':creado_por' => currentUserId(),
            ]);

            $nuevoId = $db->lastInsertId();
            setFlash('success', "Cliente <strong>{$datos['nombre']} {$datos['apellido']}</strong> creado correctamente.");
            redirect(APP_URL . '/clientes/ver.php?id=' . $nuevoId);
        }
    }
}

$pageTitle = 'Nuevo Cliente';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
  <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-outline-secondary btn-sm me-3">
    <i class="bi bi-arrow-left"></i>
  </a>
  <div>
    <h1 class="h3 mb-0 page-title">Nuevo Cliente</h1>
    <p class="text-muted mb-0 small">Completa los campos requeridos (*)</p>
  </div>
</div>

<?php showFlash(); ?>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Por favor corrige los siguientes errores:</strong><br>
    <?php foreach ($errores as $e): ?>&bull; <?= h($e) ?><br><?php endforeach; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<form method="POST" action="" novalidate class="needs-loading">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

  <!-- Datos personales -->
  <div class="form-section mb-4">
    <h5 class="mb-3 fw-semibold text-primary">
      <i class="bi bi-person me-2"></i>Datos personales
    </h5>
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" class="form-control"
               value="<?= h($datos['nombre']) ?>" required maxlength="100" autofocus>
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
               value="<?= h($datos['telefono']) ?>" maxlength="30">
      </div>
    </div>
  </div>

  <!-- Datos de empresa -->
  <div class="form-section mb-4">
    <h5 class="mb-3 fw-semibold text-primary">
      <i class="bi bi-building me-2"></i>Empresa y ubicación
    </h5>
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label class="form-label">Empresa</label>
        <input type="text" name="empresa" class="form-control"
               value="<?= h($datos['empresa']) ?>" maxlength="150">
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label">Ciudad</label>
        <input type="text" name="ciudad" class="form-control"
               value="<?= h($datos['ciudad']) ?>" maxlength="100">
      </div>
      <div class="col-12">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control"
               value="<?= h($datos['direccion']) ?>" maxlength="255">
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
        <textarea name="notas" class="form-control" rows="4"
                  placeholder="Observaciones adicionales sobre el cliente…"><?= h($datos['notas']) ?></textarea>
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
          <option value="activo"   <?= $datos['estado']==='activo'   ? 'selected':'' ?>>Activo</option>
          <option value="inactivo" <?= $datos['estado']==='inactivo' ? 'selected':'' ?>>Inactivo</option>
        </select>
      </div>
    </div>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
      <i class="bi bi-person-plus me-1"></i>Crear cliente
    </button>
    <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-outline-secondary">Cancelar</a>
  </div>
</form>

<div id="loading-overlay"><div class="spinner-border text-primary" role="status"></div></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
