<?php
/**
 * functions.php — Funciones de utilidad general
 */

/** Sanitiza una cadena para mostrarla de forma segura en HTML. */
function h(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirige a una URL y detiene la ejecución. */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Almacena un mensaje flash en sesión.
 * $tipo: 'success' | 'error' | 'warning' | 'info'
 */
function setFlash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/** Recupera y elimina el mensaje flash de sesión (una sola vez). */
function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Renderiza el mensaje flash como HTML (Bootstrap alert). */
function showFlash(): void
{
    $flash = getFlash();
    if (!$flash) return;

    $tipo = h($flash['tipo']);
    $msg  = h($flash['mensaje']);

    // Mapeo a clases de Bootstrap 5
    $map = [
        'success' => 'success',
        'error'   => 'danger',
        'warning' => 'warning',
        'info'    => 'info',
    ];
    $clase = $map[$flash['tipo']] ?? 'secondary';

    echo <<<HTML
    <div class="alert alert-{$clase} alert-dismissible fade show" role="alert">
      <i class="bi bi-{$tipo}-icon me-2"></i>{$msg}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    HTML;
}

/** Valida un email. */
function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Pagina un array y devuelve info de paginación. */
function paginar(int $total, int $pagina, int $porPagina): array
{
    $totalPaginas = max(1, (int) ceil($total / $porPagina));
    $pagina       = max(1, min($pagina, $totalPaginas));
    $offset       = ($pagina - 1) * $porPagina;

    return [
        'total'        => $total,
        'pagina'       => $pagina,
        'por_pagina'   => $porPagina,
        'total_paginas'=> $totalPaginas,
        'offset'       => $offset,
    ];
}

/** Genera la URL de paginación conservando los parámetros GET actuales. */
function urlPagina(int $pagina): string
{
    $params = $_GET;
    $params['pagina'] = $pagina;
    return '?' . http_build_query($params);
}

/** Formatea una fecha a un formato legible. */
function fechaLegible(string $fecha): string
{
    $ts = strtotime($fecha);
    return $ts ? date('d/m/Y H:i', $ts) : '-';
}

/** Trunca un texto a N caracteres. */
function truncar(string $texto, int $n = 60): string
{
    return mb_strlen($texto) > $n
        ? mb_substr($texto, 0, $n) . '…'
        : $texto;
}
