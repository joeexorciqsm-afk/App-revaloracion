<?php
/**
 * config.php — Configuración central de la aplicación
 * Ajusta DB_HOST, DB_NAME, DB_USER y DB_PASS según tu entorno.
 */

// --- Base de datos -----------------------------------------------------------
define('DB_HOST',     'localhost');
define('DB_PORT',     '3306');
define('DB_NAME',     'clientes_app');
define('DB_USER',     'root');       // Cambia si usas otro usuario
define('DB_PASS',     '');           // Cambia si tienes contraseña en MySQL
define('DB_CHARSET',  'utf8mb4');

// --- Aplicación --------------------------------------------------------------
define('APP_NAME',    'ClientesApp');
define('APP_URL',     'http://localhost/clientes-app');  // Ajusta el puerto/ruta
define('APP_VERSION', '1.0.0');

// --- Sesiones ----------------------------------------------------------------
define('SESSION_NAME',    'clientes_sess');
define('SESSION_LIFETIME', 7200);   // segundos (2 horas)

// --- Paginación --------------------------------------------------------------
define('ITEMS_POR_PAGINA', 10);

// --- Seguridad ---------------------------------------------------------------
define('BCRYPT_COST', 12);

// --- Zona horaria ------------------------------------------------------------
date_default_timezone_set('America/Mexico_City');  // Ajusta según tu país

// --- Errores (desactiva en producción) ---------------------------------------
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
