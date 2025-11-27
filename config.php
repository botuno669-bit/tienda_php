<?php
// config.php - configuraciones globales (desarrollo)
declare(strict_types=0);

// Mostrar errores en desarrollo (quitar en producción)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Ruta base del proyecto en el servidor de archivos
define('BASE_PATH', __DIR__);

// URL base para form actions / redirecciones (ajusta si tu carpeta tiene otro nombre)
define('BASE_URL', '/tienda_php');

// Helper simple para redirigir (usa absolute path)
function redirect(string $path = 'list.php'): void {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}
