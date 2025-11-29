<?php
$productos = [
    ["nombre" => "Teclado", "precio" => 50000],
    ["nombre" => "Mouse", "precio" => 30000]
];
// incluir layout y estilos
include 'includes/header.php';
?>
<div class="card">
  <h1>Lista de productos</h1>

  <div class="product-grid" style="margin-top:12px;">
    <?php foreach($productos as $p): ?>
      <div class="product-card">
        <div class="product-header">
          <div class="product-title"><?php echo htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div class="product-price"><?php echo number_format((float)$p['precio'], 2, ',', '.'); ?> <span class="currency">COP</span></div>
        </div>
        <div class="product-body">
          <div class="product-category small">Producto de ejemplo</div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

