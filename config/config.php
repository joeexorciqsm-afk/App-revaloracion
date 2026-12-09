<?php
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'clientes_app');
define('DB_USER',    'root');
define('DB_PASS',    'admin');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME',    'TechRepair');
define('APP_URL',     'http://localhost/App-revaloracion');
define('APP_VERSION', '1.0.0');

define('SESSION_NAME',     'techrepair_sess');
define('SESSION_LIFETIME', 7200);

define('ITEMS_POR_PAGINA', 10);
define('BCRYPT_COST', 12);

date_default_timezone_set('America/Mexico_City');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
