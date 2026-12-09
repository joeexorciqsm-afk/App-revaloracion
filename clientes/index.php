<?php
/**
 * clientes/index.php — Listado de clientes con búsqueda, filtros y paginación
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$db = Database::getInstance();

// ----- Parámetros de búsqueda y filtrado -----
$buscar  = trim($_GET['buscar']  ?? '');
$estado  = trim($_GET['estado']  ?? '');
$orden   = trim($_GET['orden']   ?? 'fecha_registro');
$dir     = strtoupper(trim($_GET['dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
$pagina  = max(1, (int) ($_GET['pagina'] ?? 1));

// Columnas permitidas para ordenar (whitelist)
$columnasSeg = ['nombre', 'apellido', 'email', 'empresa', 'ciudad', 'fecha_registro', 'estado'];
if (!in_array($orden, $columnasSeg)) $orden = 'fecha_registro';

// ----- Construir consulta dinámica -----
$condiciones = ['1=1'];
$params      = [];

if ($buscar !== '') {
    $condiciones[] = '(nombre LIKE :b1 OR apellido LIKE :b2 OR email LIKE :b3
                       OR telefono LIKE :b4 OR empresa LIKE :b5)';
    $like = '%' . $buscar . '%';
    $params += [':b1'=>$like, ':b2'=>$like, ':b3'=>$like, ':b4'=>$like, ':b5'=>$like];
}

if ($estado !== '') {
    $condiciones[] = 'estado = :estado';
    $params[':estado'] = $estado;
}

$where = implode(' AND ', $condiciones);

// Contar total
$countSql  = "SELECT COUNT(*) AS total FROM clientes WHERE {$where}";
$countStmt = $db->prepare($countSql);
$countStmt->execute($params);
$total = (int) $countStmt->fetch()['total'];

// Paginación
$pag    = paginar($total, $pagina, ITEMS_POR_PAGINA);
$offset = $pag['offset'];
$limit  = $pag['por_pagina'];

// Consulta con ORDER BY y LIMIT (sin interpolación de parámetros de usuario)
$sql = "SELECT id, nombre, apellido, email, telefono, empresa, ciudad, estado, fecha_registro
        FROM clientes
        WHERE {$where}
        ORDER BY {$orden} {$dir}
        LIMIT :limit OFFSET :offset";

$stmt = $db->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$clientes = $stmt->fetchAll();

// --- Función auxiliar para link de cabecera ordenable ---
function sortLink(string $col, string $label, string $ordenActual, string $dirActual): string
{
    $newDir  = ($ordenActual === $col && $dirActual === 'ASC') ? 'DESC' : 'ASC';
    $params  = array_merge($_GET, ['orden' => $col, 'dir' => $newDir, 'pagina' => 1]);
    $url     = '?' . http_build_query($params);
    $icono   = '';
    if ($ordenActual === $col) {
        $icono = $dirActual === 'ASC' ? ' <i class="bi bi-caret-up-fill"></i>' : ' <i class="bi bi-caret-down-fill"></i>';
    }
    return "<a href=\"{$url}\" class=\"text-dark text-decoration-none\">{$label}{$icono}</a>";
}

$pageTitle = 'Clientes';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Cabecera de página -->
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
  <div>
    <h1 class="h3 mb-0 page-title"><i class="bi bi-person-lines-fill text-primary me-2"></i>Clientes</h1>
    <p class="text-muted mb-0 small"><?= number_format($total) ?> registro(s) encontrado(s)</p>
  </div>
  <a href="<?= APP_URL ?>/clientes/crear.php" class="btn btn-primary">
    <i class="bi bi-plus-circle me-1"></i>Nuevo cliente
  </a>
</div>

<?php showFlash(); ?>

<!-- Formulario de búsqueda y filtros -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-body">
    <form method="GET" action="" class="row g-2 align-items-end">
      <div class="col-12 col-md-5">
        <label class="form-label small mb-1">Buscar</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="text" id="search-input" name="buscar" class="form-control"
                 placeholder="Nombre, email, teléfono, empresa…"
                 value="<?= h($buscar) ?>">
        </div>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Estado</label>
        <select name="estado" class="form-select">
          <option value="">Todos</option>
          <option value="activo"   <?= $estado === 'activo'   ? 'selected' : '' ?>>Activo</option>
          <option value="inactivo" <?= $estado === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Ordenar por</label>
        <select name="orden" class="form-select">
          <option value="fecha_registro" <?= $orden==='fecha_registro' ? 'selected':'' ?>>Fecha</option>
          <option value="nombre"         <?= $orden==='nombre'         ? 'selected':'' ?>>Nombre</option>
          <option value="empresa"        <?= $orden==='empresa'        ? 'selected':'' ?>>Empresa</option>
          <option value="ciudad"         <?= $orden==='ciudad'         ? 'selected':'' ?>>Ciudad</option>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Dir.</label>
        <select name="dir" class="form-select">
          <option value="DESC" <?= $dir==='DESC' ? 'selected':'' ?>>↓ Desc</option>
          <option value="ASC"  <?= $dir==='ASC'  ? 'selected':'' ?>>↑ Asc</option>
        </select>
      </div>
      <div class="col-6 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary flex-fill">
          <i class="bi bi-funnel"></i> Filtrar
        </button>
        <a href="<?= APP_URL ?>/clientes/index.php" class="btn btn-outline-secondary">
          <i class="bi bi-x-lg"></i>
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Tabla de clientes -->
<?php if (empty($clientes)): ?>
  <div class="text-center py-5 text-muted">
    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
    <p>No se encontraron clientes<?= $buscar ? ' para "' . h($buscar) . '"' : '' ?>.</p>
    <a href="<?= APP_URL ?>/clientes/crear.php" class="btn btn-primary">
      <i class="bi bi-plus-circle me-1"></i>Agregar el primero
    </a>
  </div>
<?php else: ?>
  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover table-clientes mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th><?= sortLink('nombre', 'Nombre', $orden, $dir) ?></th>
            <th class="d-none d-md-table-cell"><?= sortLink('email', 'Email', $orden, $dir) ?></th>
            <th class="d-none d-lg-table-cell">Teléfono</th>
            <th class="d-none d-lg-table-cell"><?= sortLink('empresa', 'Empresa', $orden, $dir) ?></th>
            <th class="d-none d-xl-table-cell"><?= sortLink('ciudad', 'Ciudad', $orden, $dir) ?></th>
            <th><?= sortLink('estado', 'Estado', $orden, $dir) ?></th>
            <th class="d-none d-xl-table-cell"><?= sortLink('fecha_registro', 'Registro', $orden, $dir) ?></th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clientes as $c): ?>
          <tr>
            <td class="text-muted small"><?= h((string) $c['id']) ?></td>
            <td>
              <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $c['id'] ?>"
                 class="fw-semibold text-decoration-none text-primary">
                <?= h($c['nombre'] . ' ' . $c['apellido']) ?>
              </a>
              <div class="text-muted small d-md-none"><?= h($c['email']) ?></div>
            </td>
            <td class="d-none d-md-table-cell text-muted small"><?= h($c['email']) ?></td>
            <td class="d-none d-lg-table-cell"><?= h($c['telefono'] ?? '-') ?></td>
            <td class="d-none d-lg-table-cell"><?= h($c['empresa'] ?? '-') ?></td>
            <td class="d-none d-xl-table-cell"><?= h($c['ciudad'] ?? '-') ?></td>
            <td>
              <?php if ($c['estado'] === 'activo'): ?>
                <span class="badge badge-activo">Activo</span>
              <?php else: ?>
                <span class="badge badge-inactivo">Inactivo</span>
              <?php endif; ?>
            </td>
            <td class="d-none d-xl-table-cell text-muted small">
              <?= fechaLegible($c['fecha_registro']) ?>
            </td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                <a href="<?= APP_URL ?>/clientes/ver.php?id=<?= $c['id'] ?>"
                   class="btn btn-sm btn-outline-info btn-action"
                   data-bs-toggle="tooltip" title="Ver detalle">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= APP_URL ?>/clientes/editar.php?id=<?= $c['id'] ?>"
                   class="btn btn-sm btn-outline-warning btn-action"
                   data-bs-toggle="tooltip" title="Editar">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="<?= APP_URL ?>/clientes/eliminar.php?id=<?= $c['id'] ?>"
                   class="btn btn-sm btn-outline-danger btn-action"
                   data-confirm="¿Eliminar a <?= h($c['nombre'] . ' ' . $c['apellido']) ?>? Esta acción no se puede deshacer."
                   data-bs-toggle="tooltip" title="Eliminar">
                  <i class="bi bi-trash"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Paginación -->
  <?php if ($pag['total_paginas'] > 1): ?>
  <nav class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <small class="text-muted">
      Página <?= $pag['pagina'] ?> de <?= $pag['total_paginas'] ?>
      (<?= $total ?> registros)
    </small>
    <ul class="pagination mb-0">
      <li class="page-item <?= $pag['pagina'] <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= urlPagina(1) ?>">
          <i class="bi bi-chevron-double-left"></i>
        </a>
      </li>
      <li class="page-item <?= $pag['pagina'] <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= urlPagina($pag['pagina'] - 1) ?>">
          <i class="bi bi-chevron-left"></i>
        </a>
      </li>

      <?php
      $inicio = max(1, $pag['pagina'] - 2);
      $fin    = min($pag['total_paginas'], $pag['pagina'] + 2);
      for ($p = $inicio; $p <= $fin; $p++):
      ?>
        <li class="page-item <?= $p === $pag['pagina'] ? 'active' : '' ?>">
          <a class="page-link" href="<?= urlPagina($p) ?>"><?= $p ?></a>
        </li>
      <?php endfor; ?>

      <li class="page-item <?= $pag['pagina'] >= $pag['total_paginas'] ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= urlPagina($pag['pagina'] + 1) ?>">
          <i class="bi bi-chevron-right"></i>
        </a>
      </li>
      <li class="page-item <?= $pag['pagina'] >= $pag['total_paginas'] ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= urlPagina($pag['total_paginas']) ?>">
          <i class="bi bi-chevron-double-right"></i>
        </a>
      </li>
    </ul>
  </nav>
  <?php endif; ?>
<?php endif; ?>

<!-- Spinner overlay -->
<div id="loading-overlay"><div class="spinner-border text-primary" role="status"></div></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
