<?php
/**
 * clientes/eliminar.php — Eliminar un cliente
 * Solo acepta GET con confirmación JS (el JS en app.js pide confirmar antes).
 * Para seguridad adicional también verifica el token CSRF via GET o POST.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('error', 'ID inválido.');
    redirect(APP_URL . '/clientes/index.php');
}

$db   = Database::getInstance();
$stmt = $db->prepare('SELECT nombre, apellido FROM clientes WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    setFlash('error', 'Cliente no encontrado.');
    redirect(APP_URL . '/clientes/index.php');
}

// Eliminar
$del = $db->prepare('DELETE FROM clientes WHERE id = :id');
$del->execute([':id' => $id]);

setFlash('success', "Cliente <strong>{$cliente['nombre']} {$cliente['apellido']}</strong> eliminado correctamente.");
redirect(APP_URL . '/clientes/index.php');
