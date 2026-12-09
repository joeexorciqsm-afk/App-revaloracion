<?php
/**
 * index.php — Dashboard principal
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$db = Database::getInstance();

// ----- Estadísticas -----
$statsQuery = fn(string $sql, array $params = []) => (function() use ($db, $sql, $params) {
    $s = $db->prepare($sql);
    $s->execute($params);
    return $s->fetchColumn();
})();

$totalClientes   = (int) $statsQuery('SELECT COUNT(*) FROM clientes');
$clientesActivos = (int) $statsQuery("SELECT COUNT(*) FROM clientes WHERE estado = 'activo'");
$clientesHoy     = (int) $statsQuery("SELECT COUNT(*) FROM clientes WHERE DATE(fecha_registro) = CURDATE()");
$clientesMes     = (int) $statsQuery("SELECT COUNT(*) FROM clientes WHERE YEAR(fecha_registro) = YEAR(CURDATE()) AND MONTH(fecha_registro) = MONTH(CURDATE())");

// Últimos 5 clientes
$ultimos = $db->query(
    "SELECT id, nombre, apellido, email, empresa, estado, fecha_registro
     FROM clientes ORDER BY fecha_registro DESC LIMIT 5"
)->fetchAll();

// Clientes por empresa (top 5)
$porEmpresa = $db->query(
    "SELECT empresa, COUNT(*) as total FROM clientes
     WHERE empresa IS NOT NULL AND empresa != ''
     GROUP BY empresa ORDER BY total DESC LIMIT 5"
)->fetchAll();

// Distribución por estado
$porEstado = $db->query(
    "SELECT estado, COUNT(*) as total FROM clientes GROUP BY estado"
)->fetchAll();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Saludo -->
<div class="mb-4">
  <h1 class="h3 mb-1 page-title">
    <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard
  </h1>
  <p class="text-muted mb-0">
    Bienvenido, <strong><?= h(currentUserName()) ?></strong> · <?= date('d/m/Y') ?>
  </p>
</div>

<?php showFlash(); ?>

<!-- Tarjetas de estadísticas -->
<div class="row g-3 mb-4">

  <div class="col-6 col-xl-3">
    <div class="card stat-card shadow-sm">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div class="stat-icon bg-primary bg-opacity-10">
          <i class="bi bi-people-fill text-primary"></i>
        </div>
        <div>
          <div class="text-muted small">Total Clientes</div>
          <div class="fs-3 fw-bold"><?= number_format($totalClientes) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="card stat-card shadow-sm">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div class="stat-icon bg-success bg-opacity-10">
          <i class="bi bi-person-check-fill text-success"></i>
        </div>
        <div>
          <div class="text-muted small">Activos</div>
          <div class="fs-3 fw-bold text-success"><?= number_format($clientesActivos) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="card stat-card shadow-sm">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div class="stat-icon bg-warning bg-opacity-10">
          <i class="bi bi-calendar-day-fill text-warning"></i>
        </div>
        <div>
          <div class="text-muted small">Registrados hoy</div>
          <div class="fs-3 fw-bold text-warning"><?= number_format($clientesHoy) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="card stat-card shadow-sm">
      <div class="card-body d-flex align-items-center gap-3 p-3">
        <div class="stat-icon bg-info bg-opacity-10">
          <i class="bi bi-calendar-month-fill text-info"></i>
        </div>
        <div>
          <div class="text-muted small">Este mes</div>
          <div class="fs-3 fw-bold text-info"><?= number_format($clientesMes) ?></div>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="row g-4">

  <!-- Últimos clientes -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-clock-history text-primary me-2"></i>Últimos clientes registrados
        </h6>
        <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-sm btn-outline-primary">
          Ver todos
        </a>
      </div>
      <div class="card-body p-0">
        <?php if (empty($ultimos)): ?>
          <div class="text-center py-4 text-muted">
            <i class="bi bi-inbox d-block mb-2 fs-3"></i>
            No hay clientes aún.
            <a href="<?= APP_URL ?>/clientes/crear.php">Crea el primero</a>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover mb-0 table-clientes">
              <thead>
                <tr>
                  <th>Nombre</th>
                  <th class="d-none d-md-table-cell">Empresa</th>
                  <th>Estado</th>
                  <th class="d-none d-sm-table-cell">Registrado</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($ultimos as $c): ?>
                <tr>
                  <td>
                    <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $c['id'] ?>"
                       class="fw-semibold text-decoration-none">
                      <?= h($c['nombre'] . ' ' . $c['apellido']) ?>
                    </a>
                    <div class="text-muted small"><?= h($c['email']) ?></div>
                  </td>
                  <td class="d-none d-md-table-cell text-muted"><?= h($c['empresa'] ?? '-') ?></td>
                  <td>
                    <span class="badge <?= $c['estado']==='activo' ? 'badge-activo':'badge-inactivo' ?>">
                      <?= ucfirst(h($c['estado'])) ?>
                    </span>
                  </td>
                  <td class="d-none d-sm-table-cell text-muted small">
                    <?= fechaLegible($c['fecha_registro']) ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Panel lateral -->
  <div class="col-lg-4">

    <!-- Distribución por estado -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-transparent py-3">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-pie-chart text-success me-2"></i>Por estado
        </h6>
      </div>
      <div class="card-body">
        <?php foreach ($porEstado as $row): ?>
          <?php
          $pct  = $totalClientes > 0 ? round(($row['total'] / $totalClientes) * 100) : 0;
          $cls  = $row['estado'] === 'activo' ? 'success' : 'secondary';
          ?>
          <div class="mb-3">
            <div class="d-flex justify-content-between small mb-1">
              <span><?= ucfirst(h($row['estado'])) ?></span>
              <span class="text-muted"><?= $row['total'] ?> (<?= $pct ?>%)</span>
            </div>
            <div class="progress" style="height:8px;">
              <div class="progress-bar bg-<?= $cls ?>" style="width:<?= $pct ?>%"></div>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($porEstado)): ?>
          <p class="text-muted small mb-0">Sin datos.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Top empresas -->
    <?php if (!empty($porEmpresa)): ?>
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-transparent py-3">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-building text-warning me-2"></i>Top empresas
        </h6>
      </div>
      <div class="list-group list-group-flush">
        <?php foreach ($porEmpresa as $emp): ?>
          <div class="list-group-item d-flex justify-content-between align-items-center py-2">
            <span class="small text-truncate me-2"><?= h($emp['empresa']) ?></span>
            <span class="badge bg-primary rounded-pill"><?= $emp['total'] ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Acciones rápidas -->
    <div class="card border-0 shadow-sm mt-4">
      <div class="card-header bg-transparent py-3">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-lightning-charge text-primary me-2"></i>Acciones rápidas
        </h6>
      </div>
      <div class="card-body d-grid gap-2">
        <a href="<?= APP_URL ?>/clientes/crear.php" class="btn btn-primary btn-sm">
          <i class="bi bi-person-plus me-1"></i>Nuevo cliente
        </a>
        <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-list-ul me-1"></i>Ver todos los clientes
        </a>
        <a href="<?= APP_URL ?>/auth/perfil.php" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-person-gear me-1"></i>Mi perfil
        </a>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
