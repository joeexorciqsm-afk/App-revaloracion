<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    setFlash('error', 'ID inválido.');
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
  <div class="d-flex align-items-center gap-3">
    <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left"></i>
    </a>
    <div>
      <h1 class="page-title mb-0">
        <?= h($c['nombre'] . ' ' . $c['apellido']) ?>
        <span class="badge-<?= $c['estado'] ?> ms-2"><?= ucfirst(h($c['estado'])) ?></span>
      </h1>
      <p class="text-muted mb-0" style="font-size:.8rem;">
        Cliente #<?= $c['id'] ?> · Registrado el <?= fechaLegible($c['fecha_registro']) ?>
      </p>
    </div>
  </div>
  <?php if (isAdmin()): ?>
  <div class="d-flex gap-2">
    <a href="<?= APP_URL ?>/clientes/editar.php?id=<?= $c['id'] ?>" class="btn btn-primary">
      <i class="bi bi-pencil me-1"></i>Editar
    </a>
    <a href="<?= APP_URL ?>/clientes/eliminar.php?id=<?= $c['id'] ?>"
       class="btn btn-outline-secondary"
       style="color:var(--color-danger);border-color:var(--color-danger);"
       data-confirm="¿Eliminar a <?= h($c['nombre'] . ' ' . $c['apellido']) ?>? Esta acción no se puede deshacer.">
      <i class="bi bi-trash me-1"></i>Eliminar
    </a>
  </div>
  <?php endif; ?>
</div>

<?php showFlash(); ?>

<div class="row g-3">

  <div class="col-lg-8">

    <div class="card mb-3">
      <div class="card-header"><i class="bi bi-person me-2 text-muted"></i>Datos del cliente</div>
      <div class="card-body">
        <div class="row g-3">
          <?php
          function campo(string $label, ?string $val): void {
              echo '<div class="col-sm-6">';
              echo   '<p class="text-muted mb-1" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">' . $label . '</p>';
              echo   '<p class="mb-0 fw-semibold">' . ($val ? htmlspecialchars($val, ENT_QUOTES, 'UTF-8') : '<span class="text-muted" style="font-weight:400;">—</span>') . '</p>';
              echo '</div>';
          }
          campo('Nombre',    $c['nombre']);
          campo('Apellido',  $c['apellido']);
          campo('Email',     $c['email']);
          campo('Teléfono',  $c['telefono']);
          campo('Empresa',   $c['empresa']);
          campo('Ciudad',    $c['ciudad']);
          ?>
          <?php if ($c['direccion']): ?>
          <div class="col-12">
            <p class="text-muted mb-1" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Dirección</p>
            <p class="mb-0 fw-semibold"><?= h($c['direccion']) ?></p>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header"><i class="bi bi-wrench me-2 text-muted"></i>Reparación</div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-12">
            <p class="text-muted mb-1" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Problema reportado</p>
            <?php if ($c['problema']): ?>
              <div class="p-3 rounded" style="background:#f8fafc;font-size:.85rem;line-height:1.6;">
                <?= nl2br(h($c['problema'])) ?>
              </div>
            <?php else: ?>
              <p class="text-muted mb-0">—</p>
            <?php endif; ?>
          </div>
          <div class="col-sm-6">
            <p class="text-muted mb-1" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Fecha de entrega</p>
            <p class="mb-0 fw-semibold">
              <?= $c['fecha_entrega'] ? fechaLegible($c['fecha_entrega']) : '<span class="text-muted" style="font-weight:400;">—</span>' ?>
            </p>
          </div>
          <div class="col-sm-6">
            <p class="text-muted mb-1" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">Fecha de recogida</p>
            <p class="mb-0 fw-semibold">
              <?php
              if ($c['fecha_recogida']) {
                  $ts  = strtotime($c['fecha_recogida']);
                  $hoy = time();
                  $color = $ts < $hoy ? 'color:var(--color-danger);' : 'color:var(--color-success);';
                  echo '<span style="' . $color . '">' . fechaLegible($c['fecha_recogida']) . '</span>';
              } else {
                  echo '<span class="text-muted" style="font-weight:400;">—</span>';
              }
              ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <?php if ($c['notas']): ?>
    <div class="card">
      <div class="card-header"><i class="bi bi-card-text me-2 text-muted"></i>Notas internas</div>
      <div class="card-body" style="font-size:.85rem;line-height:1.6;">
        <?= nl2br(h($c['notas'])) ?>
      </div>
    </div>
    <?php endif; ?>

  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><i class="bi bi-info-circle me-2 text-muted"></i>Resumen</div>
      <div class="card-body p-0">
        <table class="table table-sm mb-0">
          <tr>
            <td class="text-muted" style="font-size:.8rem;padding:.6rem 1rem;">ID</td>
            <td style="padding:.6rem 1rem;">#<?= $c['id'] ?></td>
          </tr>
          <tr>
            <td class="text-muted" style="font-size:.8rem;padding:.6rem 1rem;">Estado</td>
            <td style="padding:.6rem 1rem;"><span class="badge-<?= $c['estado'] ?>"><?= ucfirst(h($c['estado'])) ?></span></td>
          </tr>
          <tr>
            <td class="text-muted" style="font-size:.8rem;padding:.6rem 1rem;">Registrado</td>
            <td style="padding:.6rem 1rem;font-size:.8rem;"><?= fechaLegible($c['fecha_registro']) ?></td>
          </tr>
        </table>
      </div>
      <?php if (isAdmin()): ?>
      <div class="card-body border-top">
        <div class="d-grid gap-2">
          <a href="<?= APP_URL ?>/clientes/editar.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Editar cliente
          </a>
          <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-list me-1"></i>Ver todos
          </a>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
