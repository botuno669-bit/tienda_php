<?php
include 'conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}

// obtener factura y cliente
$stmt = $pdo->prepare("SELECT f.*, c.nombre AS cliente_nombre, c.email AS cliente_email
                       FROM facturas f
                       LEFT JOIN clientes c ON f.cliente_id = c.id
                       WHERE f.id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$factura = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$factura) {
    die('Factura no encontrada.');
}

// obtener items de detalle
$stmt = $pdo->prepare("SELECT df.*, p.nombre AS producto_nombre FROM detalle_factura df LEFT JOIN productos p ON df.producto_id = p.id WHERE df.factura_id = :id");
$stmt->execute([':id' => $id]);
$detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// productos para añadir
$prodStmt = $pdo->query("SELECT id, nombre, precio FROM productos ORDER BY nombre");
$productos = $prodStmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<div class="card">
  <div class="row">
    <h2 style="margin:0">Factura #<?php echo htmlspecialchars($factura['id']); ?></h2>
    <div class="right small"><?php echo htmlspecialchars($factura['cliente_nombre'] . ' — ' . $factura['cliente_email']); ?></div>
  </div>

  <h3 style="margin-top:12px">Detalles</h3>
  <table class="table">
    <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio unitario</th><th>Total</th><th style="width:130px">Acciones</th></tr></thead>
    <tbody>
      <?php if (!$detalles): ?>
        <tr><td colspan="5"><em>No hay productos todavía.</em></td></tr>
      <?php endif; ?>
      <?php foreach($detalles as $d): ?>
        <tr>
          <td><?php echo htmlspecialchars($d['producto_nombre'] ?? ('#'.$d['producto_id']), ENT_QUOTES, 'UTF-8'); ?></td>
          <td>
            <form action="update_invoice_item.php" method="POST" style="display:inline">
              <input type="hidden" name="item_id" value="<?php echo $d['id']; ?>">
              <input type="number" name="cantidad" min="1" value="<?php echo $d['cantidad']; ?>" style="width:70px; padding:6px;">
              <button class="btn btn-ghost" type="submit">Actualizar</button>
            </form>
          </td>
          <td><?php echo number_format($d['precio_unitario'], 2, ',', '.'); ?></td>
          <td><?php echo number_format($d['total'], 2, ',', '.'); ?></td>
          <td>
            <form action="delete_invoice_item.php" method="POST" style="display:inline">
              <input type="hidden" name="item_id" value="<?php echo $d['id']; ?>">
              <input type="hidden" name="factura_id" value="<?php echo $id; ?>">
              <button class="btn btn-danger" type="submit" onclick="return confirm('Eliminar línea?')">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h3 style="margin-top:12px">Agregar producto</h3>
  <form action="add_invoice_item.php" method="POST">
    <input type="hidden" name="factura_id" value="<?php echo $id; ?>">
    <div style="display:flex; gap:8px; align-items:center;">
      <select name="producto_id" required>
        <option value="">-- Selecciona producto --</option>
        <?php foreach($productos as $p): ?>
          <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nombre'] . ' — ' . number_format($p['precio'],2,',','.')); ?></option>
        <?php endforeach; ?>
      </select>
      <input type="number" name="cantidad" min="1" value="1" style="width:90px; padding:6px;">
      <button class="btn btn-primary" type="submit">Añadir</button>
      <a class="btn btn-ghost" href="view_invoice.php?id=<?php echo $id; ?>">Ver factura</a>
    </div>
  </form>

  <div style="margin-top:16px; display:flex; justify-content:flex-end; gap:8px;">
    <div style="align-self:center; color:var(--muted)">Total: <strong><?php echo number_format($factura['total'],2,',','.'); ?></strong></div>
    <a class="btn btn-primary" href="view_invoice.php?id=<?php echo $id; ?>">Finalizar y ver factura</a>
    <a class="btn btn-ghost" href="list.php">Volver</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
