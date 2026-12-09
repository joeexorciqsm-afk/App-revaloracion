<?php
/**
 * auth/logout.php — Cierre de sesión
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

// Destruir todos los datos de sesión
$_SESSION = [];

// Eliminar cookie de sesión
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

setFlash('info', 'Has cerrado sesión correctamente.');
redirect(APP_URL . '/auth/login.php');
