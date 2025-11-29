<?php
// store.php
include "conexion.php";

// Validación básica y saneamiento
$nombre = trim($_POST['nombre'] ?? '');
$precio_raw = $_POST['precio'] ?? '';
$categoria_id = $_POST['categoria_id'] ?? '';

if ($nombre === '' || $precio_raw === '' || $categoria_id === '') {
    die('Todos los campos son obligatorios.');
}

// normalizar precio (acepta coma o punto)
$precio = str_replace(',', '.', $precio_raw);
if (!is_numeric($precio)) {
    die('Precio inválido.');
}
$precio = number_format((float)$precio, 2, '.', '');

// validar categoria_id
$categoria_id = filter_var($categoria_id, FILTER_VALIDATE_INT);
if ($categoria_id === false) {
    die('Categoría inválida.');
}

try {
    $sql = "INSERT INTO productos (nombre, precio, categoria_id) VALUES (:n, :p, :c)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':n' => $nombre,
        ':p' => $precio,
        ':c' => $categoria_id
    ]);
    header("Location: list.php");
    exit;
} catch (PDOException $e) {
    die("Error al guardar: " . $e->getMessage());
}
