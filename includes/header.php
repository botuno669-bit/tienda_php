<?php
// includes/header.php
// Nota: no inicies sesión aquí si no la necesitas
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi Tienda PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?php echo BASE_URL; ?>/list.php">Mi Tienda</a>
    <div>
      <a class="btn btn-sm btn-success" href="<?php echo BASE_URL; ?>/create.php">Nuevo producto</a>
    </div>
  </div>
</nav>
<div class="container">
