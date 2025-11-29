<?php
include 'conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT f.*, c.nombre AS cliente_nombre, c.email AS cliente_email FROM facturas f LEFT JOIN clientes c ON f.cliente_id = c.id WHERE f.id = :id");
$stmt->execute([':id' => $id]);
$factura = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$factura) die('Factura no encontrada.');

$stmt = $pdo->prepare("SELECT df.*, p.nombre AS producto_nombre FROM detalle_factura df LEFT JOIN productos p ON df.producto_id = p.id WHERE df.factura_id = :f");
$stmt->execute([':f' => $id]);
$detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<div class="invoice-card">
  <div class="invoice-header">
    <div class="brand-left">
      <div class="logo-big">MT</div>
      <div>
        <h2>Mini Tienda</h2>
        <div class="muted">Factura</div>
      </div>
    </div>

    <div class="invoice-meta">
      <div>Factura #: <strong><?php echo $factura['id']; ?></strong></div>
      <div>Fecha: <?php echo $factura['fecha']; ?></div>
      <div>Cliente: <?php echo htmlspecialchars($factura['cliente_nombre'] . ' — ' . $factura['cliente_email']); ?></div>
    </div>
  </div>

  <div class="invoice-body">
    <table class="invoice-table">
      <thead>
        <tr><th>#</th><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Total</th></tr>
      </thead>
      <tbody>
        <?php $i=1; foreach($detalles as $d): ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($d['producto_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo $d['cantidad']; ?></td>
            <td><?php echo number_format($d['precio_unitario'],2,',','.'); ?></td>
            <td><?php echo number_format($d['total'],2,',','.'); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="invoice-summary">
      <div class="summary-row"><span>Total</span><span><?php echo number_format($factura['total'],2,',','.'); ?></span></div>
    </div>
  </div>

  <div style="display:flex; gap:8px; margin-top:16px; justify-content:flex-end;">
    <button class="btn btn-primary" onclick="window.print()">Imprimir factura</button>
    <a class="btn btn-ghost" href="list.php">Volver</a>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
