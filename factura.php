<?php
include 'conexion.php';
include 'includes/header.php';

$ids = $_POST['ids'] ?? [];
$qtys = $_POST['qty'] ?? [];

if (!is_array($ids) || count($ids) === 0) {
    echo '<div class="card"><h3>Error</h3><p>No seleccionaste ningún producto. <a href="list.php">Volver</a></p></div>';
    include 'includes/footer.php';
    exit;
}

$ids = array_values(array_filter(array_map('intval', $ids), function($v){ return $v > 0; }));
if (count($ids) === 0) {
    echo '<div class="card"><h3>Error</h3><p>IDs inválidos.</p></div>';
    include 'includes/footer.php';
    exit;
}

$placeholders = rtrim(str_repeat('?,', count($ids)), ',');
$sql = "SELECT p.*, c.nombre AS categoria_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id IN ($placeholders) ORDER BY FIELD(p.id," . implode(',', $ids) . ")";
$stmt = $pdo->prepare($sql);
$stmt->execute($ids);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$items) {
    echo '<div class="card"><h3>Error</h3><p>No se encontraron productos seleccionados.</p></div>';
    include 'includes/footer.php';
    exit;
}

$taxRate = 0.12;
$subtotal = 0;
$rows = [];

foreach ($items as $it) {
    $id = (int)$it['id'];
    $price = (float)$it['precio'];
    $qty = isset($qtys[$id]) ? max(1, intval($qtys[$id])) : 1;
    $line = $price * $qty;
    $subtotal += $line;
    $rows[] = [
        'nombre' => $it['nombre'],
        'categoria' => $it['categoria_nombre'] ?? 'Sin categoría',
        'cantidad' => $qty,
        'precio' => $price,
        'total' => $line
    ];
}

$tax = $subtotal * $taxRate;
$total = $subtotal + $tax;
$invoiceNumber = time();
$date = date('d/m/Y H:i');
?>

<div class="invoice-card">
  <div class="invoice-header">
    <div class="brand-left">
      <div class="logo-big">MT</div>
      <div>
        <h2>Mini Tienda</h2>
        <div class="muted">Factura de compra</div>
      </div>
    </div>

    <div class="invoice-meta">
      <div>Factura #: <strong><?php echo $invoiceNumber; ?></strong></div>
      <div>Fecha: <?php echo $date; ?></div>
    </div>
  </div>

  <div class="invoice-body">
    <table class="invoice-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Producto</th>
          <th>Categoría</th>
          <th>Cantidad</th>
          <th>Precio unitario</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; foreach($rows as $r): ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($r['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($r['categoria'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo $r['cantidad']; ?></td>
            <td><?php echo number_format($r['precio'], 2, ',', '.'); ?></td>
            <td><?php echo number_format($r['total'], 2, ',', '.'); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="invoice-summary">
      <div class="summary-row"><span>Subtotal</span><span><?php echo number_format($subtotal, 2, ',', '.'); ?></span></div>
      <div class="summary-row"><span>IVA (<?php echo ($taxRate*100); ?>%)</span><span><?php echo number_format($tax, 2, ',', '.'); ?></span></div>
      <div class="summary-row total"><span>Total</span><span><?php echo number_format($total, 2, ',', '.'); ?></span></div>
    </div>
  </div>

  <div style="display:flex; gap:8px; margin-top:16px; justify-content:flex-end;">
    <button class="btn btn-primary" onclick="window.print()">Imprimir factura</button>
    <a class="btn btn-ghost" href="list.php">Volver</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
