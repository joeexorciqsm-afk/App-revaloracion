<?php
/**
 * init_admin.php — Script de inicialización (ejecutar UNA VEZ)
 * Genera el hash correcto para el admin por defecto y lo actualiza en la BD.
 *
 * URL: http://localhost/clientes-app/init_admin.php
 * Elimina este archivo después de ejecutarlo.
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$password = 'Admin1234!';
$hash     = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

$db  = Database::getInstance();
$upd = $db->prepare("UPDATE usuarios SET password_hash = :hash WHERE email = 'admin@demo.com'");
$upd->execute([':hash' => $hash]);

if ($upd->rowCount() > 0) {
    echo '<div style="font-family:sans-serif;padding:2rem;">';
    echo '<h2 style="color:green">✔ Admin inicializado correctamente</h2>';
    echo '<p><strong>Email:</strong> admin@demo.com</p>';
    echo '<p><strong>Contraseña:</strong> Admin1234!</p>';
    echo '<p style="color:red"><strong>⚠ Elimina este archivo (init_admin.php) por seguridad.</strong></p>';
    echo '<a href="' . APP_URL . '/auth/login.php">Ir al login →</a>';
    echo '</div>';
} else {
    echo '<p style="color:red">No se encontró el usuario admin. Ejecuta primero el SQL del schema.</p>';
}
