<?php
// includes/header.php
// cargar configuraciones para usar BASE_URL en enlaces
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Mi Tienda</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS global: usar ruta absoluta basada en BASE_URL -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
</head>
<body>

<div class="container">
  <header class="header">
    <a class="brand" href="<?php echo BASE_URL; ?>/list.php">
      <div class="logo">MT</div>
      <div>
        <div style="font-weight:700">Mini Tienda</div>
        <div class="small">CRUD en PHP + MySQL</div>
      </div>
    </a>

    <div class="actions">
      <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/create.php">Nuevo producto</a>
      <a class="btn btn-ghost" href="<?php echo BASE_URL; ?>/clientes.php">Clientes</a>
    </div>
  </header>
