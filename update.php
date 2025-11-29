<?php
// update.php
include "conexion.php";

$id = $_POST['id'] ?? null;
$nombre = trim($_POST['nombre'] ?? '');
$precio_raw = $_POST['precio'] ?? '';
$categoria_id = $_POST['categoria_id'] ?? '';

$id = filter_var($id, FILTER_VALIDATE_INT);
if (!$id) {
    die('ID inválido');
}

if ($nombre === '' || $precio_raw === '' || $categoria_id === '') {
    die('Todos los campos son obligatorios.');
}

$precio = str_replace(',', '.', $precio_raw);
if (!is_numeric($precio)) {
    die('Precio inválido.');
}
$precio = number_format((float)$precio, 2, '.', '');

$categoria_id = filter_var($categoria_id, FILTER_VALIDATE_INT);
if ($categoria_id === false) {
    die('Categoría inválida.');
}

try {
    $sql = "UPDATE productos SET nombre = :n, precio = :p, categoria_id = :c WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':n' => $nombre,
        ':p' => $precio,
        ':c' => $categoria_id,
        ':id' => $id
    ]);
    header('Location: list.php');
    exit;
} catch (PDOException $e) {
    die('Error al actualizar: ' . $e->getMessage());
}
