<?php
/**
 * database.php — Clase de conexión a MySQL usando PDO
 * Patrón Singleton para reutilizar la misma conexión en toda la petición.
 */

require_once __DIR__ . '/config.php';

class Database
{
    private static ?PDO $instance = null;

    /** Devuelve la instancia PDO (crea la conexión la primera vez). */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // No expongas detalles de conexión al usuario
                error_log('DB Connection error: ' . $e->getMessage());
                die(json_encode([
                    'error' => true,
                    'mensaje' => 'No se pudo conectar a la base de datos. '
                               . 'Verifica la configuración en config/config.php.'
                ]));
            }
        }

        return self::$instance;
    }

    // Evitar clonación o deserialización del Singleton
    private function __construct() {}
    private function __clone() {}
}
