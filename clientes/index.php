<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$db = Database::getInstance();

$buscar = trim($_GET['buscar'] ?? '');
$estado = trim($_GET['estado'] ?? '');
$orden  = trim($_GET['orden']  ?? 'fecha_registro');
$dir    = strtoupper(trim($_GET['dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));

$cols = ['nombre','apellido','email','empresa','ciudad','fecha_registro','estado'];
if (!in_array($orden, $cols)) $orden = 'fecha_registro';

$cond   = ['1=1'];
$params = [];

if ($buscar !== '') {
    $cond[] = '(nombre LIKE :b1 OR apellido LIKE :b2 OR email LIKE :b3 OR telefono LIKE :b4 OR empresa LIKE :b5)';
    $like   = '%' . $buscar . '%';
    $params += [':b1'=>$like,':b2'=>$like,':b3'=>$like,':b4'=>$like,':b5'=>$like];
}

if ($estado !== '') {
    $cond[] = 'estado = :estado';
    $params[':estado'] = $estado;
}

$where = implode(' AND ', $cond);

$total = (int) $db->prepare("SELECT COUNT(*) FROM clientes WHERE {$where}")
                   ->execute($params) ? (function() use ($db, $where, $params) {
                       $s = $db->prepare("SELECT COUNT(*) FROM clientes WHERE {$where}");
                       $s->execute($params);
                       return $s->fetchColumn();
                   })() : 0;

$countStmt = $db->prepare("SELECT COUNT(*) FROM clientes WHERE {$where}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();

$pag    = paginar($total, $pagina, ITEMS_POR_PAGINA);
$offset = $pag['offset'];
$limit  = $pag['por_pagina'];

$sql  = "SELECT id, nombre, apellido, email, telefono, empresa, ciudad, estado, fecha_entrega, fecha_recogida, fecha_registro
         FROM clientes WHERE {$where} ORDER BY {$orden} {$dir} LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$clientes = $stmt->fetchAll();

$pageTitle = 'Clientes';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
  <div>
    <h1 class="page-title mb-0">Clientes</h1>
    <p class="text-muted mb-0" style="font-size:.8rem;"><?= number_format($total) ?> registro(s)</p>
  </div>
  <?php if (isAdmin()): ?>
  <a href="<?= APP_URL ?>/clientes/crear.php" class="btn btn-primary">
    <i class="bi bi-plus me-1"></i>Nuevo cliente
  </a>
  <?php endif; ?>
</div>

<?php showFlash(); ?>

<div class="card mb-3">
  <div class="card-body py-2">
    <form method="GET" action="" class="row g-2 align-items-end">
      <div class="col-12 col-md-5">
        <input type="text" id="search-input" name="buscar" class="form-control"
               placeholder="Buscar por nombre, email, teléfono, empresa…"
               value="<?= h($buscar) ?>">
      </div>
      <div class="col-6 col-md-2">
        <select name="estado" class="form-select">
          <option value="">Todos los estados</option>
          <option value="activo"   <?= $estado==='activo'   ? 'selected':'' ?>>Activo</option>
          <option value="inactivo" <?= $estado==='inactivo' ? 'selected':'' ?>>Inactivo</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="orden" class="form-select">
          <option value="fecha_registro" <?= $orden==='fecha_registro' ? 'selected':'' ?>>Fecha registro</option>
          <option value="nombre"         <?= $orden==='nombre'         ? 'selected':'' ?>>Nombre</option>
          <option value="empresa"        <?= $orden==='empresa'        ? 'selected':'' ?>>Empresa</option>
        </select>
      </div>
      <div class="col-auto d-flex gap-2">
        <button type="submit" class="btn btn-outline-secondary">
          <i class="bi bi-search"></i>
        </button>
        <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-outline-secondary">
          <i class="bi bi-x"></i>
        </a>
      </div>
    </form>
  </div>
</div>

<?php if (empty($clientes)): ?>
<div class="card">
  <div class="card-body text-center py-5 text-muted">
    <i class="bi bi-inbox d-block fs-1 mb-3"></i>
    <p class="mb-2">No se encontraron clientes<?= $buscar ? ' para "'.h($buscar).'"' : '' ?>.</p>
    <?php if (isAdmin()): ?>
    <a href="<?= APP_URL ?>/clientes/crear.php" class="btn btn-primary btn-sm">
      <i class="bi bi-plus me-1"></i>Agregar el primero
    </a>
    <?php endif; ?>
  </div>
</div>
<?php else: ?>

<div class="card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Cliente</th>
          <th class="d-none d-md-table-cell">Email</th>
          <th class="d-none d-lg-table-cell">Empresa</th>
          <th class="d-none d-lg-table-cell">Recogida</th>
          <th>Estado</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clientes as $c): ?>
        <tr>
          <td class="text-muted"><?= $c['id'] ?></td>
          <td>
            <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $c['id'] ?>"
               class="fw-semibold text-decoration-none" style="color:var(--color-accent);">
              <?= h($c['nombre'] . ' ' . $c['apellido']) ?>
            </a>
            <div class="d-md-none text-muted" style="font-size:.77rem;"><?= h($c['email']) ?></div>
          </td>
          <td class="d-none d-md-table-cell text-muted" style="font-size:.82rem;"><?= h($c['email']) ?></td>
          <td class="d-none d-lg-table-cell text-muted"><?= h($c['empresa'] ?? '—') ?></td>
          <td class="d-none d-lg-table-cell" style="font-size:.8rem;">
            <?php
            if ($c['fecha_recogida']) {
                $ts    = strtotime($c['fecha_recogida']);
                $color = $ts < time() ? 'color:var(--color-danger);' : '';
                echo '<span style="' . $color . '">' . fechaLegible($c['fecha_recogida']) . '</span>';
            } else {
                echo '<span class="text-muted">—</span>';
            }
            ?>
          </td>
          <td><span class="badge-<?= $c['estado'] ?>"><?= ucfirst(h($c['estado'])) ?></span></td>
          <td class="text-center">
            <div class="d-flex gap-1 justify-content-center">
              <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $c['id'] ?>"
                 class="btn btn-sm btn-outline-secondary" title="Ver">
                <i class="bi bi-eye"></i>
              </a>
              <?php if (isAdmin()): ?>
              <a href="<?= APP_URL ?>/clientes/editar.php?id=<?= $c['id'] ?>"
                 class="btn btn-sm btn-outline-secondary" title="Editar">
                <i class="bi bi-pencil"></i>
              </a>
              <a href="<?= APP_URL ?>/clientes/eliminar.php?id=<?= $c['id'] ?>"
                 class="btn btn-sm btn-outline-secondary" title="Eliminar"
                 style="color:var(--color-danger);"
                 data-confirm="¿Eliminar a <?= h($c['nombre'] . ' ' . $c['apellido']) ?>? Esta acción no se puede deshacer.">
                <i class="bi bi-trash"></i>
              </a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($pag['total_paginas'] > 1): ?>
<nav class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
  <small class="text-muted">Página <?= $pag['pagina'] ?> de <?= $pag['total_paginas'] ?></small>
  <ul class="pagination mb-0">
    <li class="page-item <?= $pag['pagina'] <= 1 ? 'disabled':'' ?>">
      <a class="page-link" href="<?= urlPagina(1) ?>"><i class="bi bi-chevron-double-left"></i></a>
    </li>
    <li class="page-item <?= $pag['pagina'] <= 1 ? 'disabled':'' ?>">
      <a class="page-link" href="<?= urlPagina($pag['pagina']-1) ?>"><i class="bi bi-chevron-left"></i></a>
    </li>
    <?php for ($p = max(1,$pag['pagina']-2); $p <= min($pag['total_paginas'],$pag['pagina']+2); $p++): ?>
    <li class="page-item <?= $p===$pag['pagina']?'active':'' ?>">
      <a class="page-link" href="<?= urlPagina($p) ?>"><?= $p ?></a>
    </li>
    <?php endfor; ?>
    <li class="page-item <?= $pag['pagina'] >= $pag['total_paginas'] ? 'disabled':'' ?>">
      <a class="page-link" href="<?= urlPagina($pag['pagina']+1) ?>"><i class="bi bi-chevron-right"></i></a>
    </li>
    <li class="page-item <?= $pag['pagina'] >= $pag['total_paginas'] ? 'disabled':'' ?>">
      <a class="page-link" href="<?= urlPagina($pag['total_paginas']) ?>"><i class="bi bi-chevron-double-right"></i></a>
    </li>
  </ul>
</nav>
<?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
