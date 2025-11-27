<?php
// conexion.php
require_once __DIR__ . '/config.php';

$host = '127.0.0.1';
$db   = 'inventario';
$charset = 'utf8mb4';
$usuario = 'root';
$contrasena = '';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $usuario, $contrasena, $options);
} catch (PDOException $e) {
    // Mensaje claro y útil para desarrollo
    die('Error en la conexión a la base de datos: ' . $e->getMessage());
}
