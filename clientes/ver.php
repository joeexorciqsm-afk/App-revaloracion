<?php
/**
 * clientes/ver.php — Vista de detalle de un cliente
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    setFlash('error', 'ID de cliente inválido.');
    redirect(APP_URL . '/clientes/index.php');
}

$db   = Database::getInstance();
$stmt = $db->prepare('SELECT * FROM clientes WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$c = $stmt->fetch();

if (!$c) {
    setFlash('error', 'Cliente no encontrado.');
    redirect(APP_URL . '/clientes/index.php');
}

$pageTitle = h($c['nombre'] . ' ' . $c['apellido']);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
  <div class="d-flex align-items-center">
    <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-outline-secondary btn-sm me-3">
      <i class="bi bi-arrow-left"></i>
    </a>
    <div>
      <h1 class="h3 mb-0 page-title">
        <?= h($c['nombre'] . ' ' . $c['apellido']) ?>
        <?php if ($c['estado'] === 'activo'): ?>
          <span class="badge badge-activo ms-2">Activo</span>
        <?php else: ?>
          <span class="badge badge-inactivo ms-2">Inactivo</span>
        <?php endif; ?>
      </h1>
      <p class="text-muted mb-0 small">Cliente #<?= $c['id'] ?> · Registrado el <?= fechaLegible($c['fecha_registro']) ?></p>
    </div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= APP_URL ?>/clientes/editar.php?id=<?= $c['id'] ?>"
       class="btn btn-warning text-dark">
      <i class="bi bi-pencil me-1"></i>Editar
    </a>
    <a href="<?= APP_URL ?>/clientes/eliminar.php?id=<?= $c['id'] ?>"
       class="btn btn-outline-danger"
       data-confirm="¿Eliminar a <?= h($c['nombre'] . ' ' . $c['apellido']) ?>? Esta acción no se puede deshacer.">
      <i class="bi bi-trash me-1"></i>Eliminar
    </a>
  </div>
</div>

<?php showFlash(); ?>

<div class="row g-4">
  <!-- Datos del cliente -->
  <div class="col-lg-8">
    <div class="form-section h-100">
      <h5 class="mb-4 fw-semibold text-primary border-bottom pb-2">
        <i class="bi bi-person-badge me-2"></i>Información del cliente
      </h5>

      <div class="row g-3">
        <!-- Campo helper -->
        <?php function campo(string $label, ?string $val, string $icon = 'dash'): void {
            $val = $val ?: null;
            echo '<div class="col-12 col-sm-6">';
            echo   '<p class="text-muted small mb-1"><i class="bi bi-' . $icon . ' me-1"></i>' . $label . '</p>';
            echo   '<p class="fw-semibold mb-0">' . ($val ? htmlspecialchars($val, ENT_QUOTES, 'UTF-8') : '<span class="text-muted fst-italic">—</span>') . '</p>';
            echo '</div>';
        } ?>

        <?php campo('Nombre',    $c['nombre'],    'person') ?>
        <?php campo('Apellido',  $c['apellido'],  'person') ?>
        <?php campo('Email',     $c['email'],     'envelope') ?>
        <?php campo('Teléfono',  $c['telefono'],  'telephone') ?>
        <?php campo('Empresa',   $c['empresa'],   'building') ?>
        <?php campo('Ciudad',    $c['ciudad'],    'geo-alt') ?>
        <div class="col-12">
          <p class="text-muted small mb-1"><i class="bi bi-map me-1"></i>Dirección</p>
          <p class="fw-semibold mb-0">
            <?= $c['direccion'] ? h($c['direccion']) : '<span class="text-muted fst-italic">—</span>' ?>
          </p>
        </div>

        <?php if ($c['notas']): ?>
        <div class="col-12">
          <p class="text-muted small mb-1"><i class="bi bi-card-text me-1"></i>Notas</p>
          <div class="bg-light rounded p-3 small">
            <?= nl2br(h($c['notas'])) ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Resumen lateral -->
  <div class="col-lg-4">
    <div class="form-section mb-4">
      <h6 class="text-muted text-uppercase small mb-3">Resumen</h6>
      <div class="d-flex align-items-center justify-content-center mb-3">
        <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
             style="width:80px;height:80px;">
          <i class="bi bi-person-fill text-primary fs-1"></i>
        </div>
      </div>
      <table class="table table-sm table-borderless">
        <tr>
          <td class="text-muted small">ID</td>
          <td class="fw-semibold">#<?= $c['id'] ?></td>
        </tr>
        <tr>
          <td class="text-muted small">Estado</td>
          <td>
            <?php if ($c['estado'] === 'activo'): ?>
              <span class="badge badge-activo">Activo</span>
            <?php else: ?>
              <span class="badge badge-inactivo">Inactivo</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td class="text-muted small">Registrado</td>
          <td class="small"><?= fechaLegible($c['fecha_registro']) ?></td>
        </tr>
      </table>
    </div>

    <div class="d-grid gap-2">
      <a href="<?= APP_URL ?>/clientes/editar.php?id=<?= $c['id'] ?>"
         class="btn btn-warning text-dark">
        <i class="bi bi-pencil me-1"></i>Editar cliente
      </a>
      <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-outline-secondary">
        <i class="bi bi-list me-1"></i>Ver todos los clientes
      </a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
