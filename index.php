<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$db = Database::getInstance();

$totalClientes    = (int) $db->query('SELECT COUNT(*) FROM clientes')->fetchColumn();
$clientesActivos  = (int) $db->query("SELECT COUNT(*) FROM clientes WHERE estado = 'activo'")->fetchColumn();
$clientesInactivos= (int) $db->query("SELECT COUNT(*) FROM clientes WHERE estado = 'inactivo'")->fetchColumn();

$ultimos = $db->query(
    "SELECT id, nombre, apellido, email, problema, estado, fecha_entrega, fecha_recogida, fecha_registro
     FROM clientes ORDER BY fecha_registro DESC LIMIT 8"
)->fetchAll();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="page-title mb-0">Dashboard</h1>
    <p class="text-muted mb-0" style="font-size:.82rem;">Bienvenido, <?= h(currentUserName()) ?> — <?= date('d/m/Y') ?></p>
  </div>
  <?php if (isAdmin()): ?>
  <a href="<?= APP_URL ?>/clientes/crear.php" class="btn btn-primary">
    <i class="bi bi-plus me-1"></i>Nuevo cliente
  </a>
  <?php endif; ?>
</div>

<?php showFlash(); ?>

<div class="row g-3 mb-4">

  <div class="col-12 col-md-4">
    <div class="card stat-card">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div class="stat-icon" style="background:#ebf4ff;">
          <i class="bi bi-people" style="color:#2b6cb0;"></i>
        </div>
        <div>
          <div class="stat-label">Total clientes</div>
          <div class="stat-value"><?= number_format($totalClientes) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="card stat-card">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div class="stat-icon" style="background:#f0fff4;">
          <i class="bi bi-person-check" style="color:#276749;"></i>
        </div>
        <div>
          <div class="stat-label">Activos</div>
          <div class="stat-value" style="color:#276749;"><?= number_format($clientesActivos) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="card stat-card">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div class="stat-icon" style="background:#fff5f5;">
          <i class="bi bi-person-x" style="color:#9b2c2c;"></i>
        </div>
        <div>
          <div class="stat-label">Inactivos</div>
          <div class="stat-value" style="color:#9b2c2c;"><?= number_format($clientesInactivos) ?></div>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <span><i class="bi bi-clock-history me-2 text-muted"></i>Últimos registros</span>
    <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-sm btn-outline-secondary">Ver todos</a>
  </div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Cliente</th>
          <th class="d-none d-md-table-cell">Problema</th>
          <th class="d-none d-lg-table-cell">Entrega</th>
          <th class="d-none d-lg-table-cell">Recogida</th>
          <th>Estado</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($ultimos)): ?>
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            No hay clientes registrados.
            <?php if (isAdmin()): ?>
              <a href="<?= APP_URL ?>/clientes/crear.php">Agregar primero</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php else: ?>
        <?php foreach ($ultimos as $c): ?>
        <tr>
          <td>
            <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $c['id'] ?>" class="fw-semibold text-decoration-none" style="color:var(--color-accent);">
              <?= h($c['nombre'] . ' ' . $c['apellido']) ?>
            </a>
            <div class="text-muted" style="font-size:.77rem;"><?= h($c['email']) ?></div>
          </td>
          <td class="d-none d-md-table-cell text-muted">
            <?= $c['problema'] ? h(truncar($c['problema'], 50)) : '—' ?>
          </td>
          <td class="d-none d-lg-table-cell text-muted" style="font-size:.8rem;">
            <?= $c['fecha_entrega'] ? fechaLegible($c['fecha_entrega']) : '—' ?>
          </td>
          <td class="d-none d-lg-table-cell text-muted" style="font-size:.8rem;">
            <?= $c['fecha_recogida'] ? fechaLegible($c['fecha_recogida']) : '—' ?>
          </td>
          <td>
            <span class="badge-<?= $c['estado'] ?>"><?= ucfirst(h($c['estado'])) ?></span>
          </td>
          <td>
            <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-eye"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
