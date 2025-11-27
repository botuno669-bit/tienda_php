<?php
// store.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/conexion.php';

// Validar existencia POST y sanitizar
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$precio_raw = $_POST['precio'] ?? '';

if ($nombre === '' || $precio_raw === '') {
    die('Error: todos los campos son obligatorios. <a href="' . BASE_URL . '/create.php">Volver</a>');
}

// Normalizar precio (coma -> punto) y forzar float
$precio = floatval(str_replace(',', '.', $precio_raw));

try {
    $sql = "INSERT INTO productos (nombre, precio) VALUES (:n, :p)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':n' => $nombre, ':p' => $precio]);
    redirect('list.php');
} catch (PDOException $e) {
    die('Error al guardar: ' . $e->getMessage());
}
