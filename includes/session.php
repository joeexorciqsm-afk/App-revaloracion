<?php
/**
 * session.php — Gestión segura de sesiones
 */

require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);

    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,   // Cambia a true si usas HTTPS
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/** Verifica si el usuario está autenticado; si no, redirige al login. */
function requireLogin(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: ' . APP_URL . '/auth/login.php');
        exit;
    }
}

/** Verifica si el usuario tiene rol de administrador. */
function isAdmin(): bool
{
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}

/** Devuelve el id del usuario en sesión (o null). */
function currentUserId(): ?int
{
    return isset($_SESSION['usuario_id']) ? (int) $_SESSION['usuario_id'] : null;
}

/** Devuelve el nombre del usuario en sesión. */
function currentUserName(): string
{
    return $_SESSION['usuario_nombre'] ?? 'Invitado';
}

/** Genera y almacena un token CSRF en sesión. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Valida el token CSRF enviado en un formulario. */
function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Token CSRF inválido. Recarga la página e inténtalo de nuevo.');
    }
}
