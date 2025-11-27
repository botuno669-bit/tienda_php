<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die('ID inválido');
}

try {
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    redirect('list.php');
} catch (PDOException $e) {
    die('Error al eliminar: ' . $e->getMessage());
}
