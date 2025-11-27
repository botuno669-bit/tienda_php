<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/conexion.php';

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$precio_raw = $_POST['precio'] ?? '';

if ($id <= 0 || $nombre === '' || $precio_raw === '') {
    die('Datos incompletos');
}

$precio = floatval(str_replace(',', '.', $precio_raw));

try {
    $sql = "UPDATE productos SET nombre = :n, precio = :p WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':n' => $nombre, ':p' => $precio, ':id' => $id]);
    redirect('list.php');
} catch (PDOException $e) {
    die('Error al actualizar: ' . $e->getMessage());
}
