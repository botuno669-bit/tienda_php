<?php
include 'conexion.php';

// esperar ids[] y qty[] por POST (desde list.php)
$ids = $_POST['ids'] ?? [];
$qtys = $_POST['qty'] ?? [];

if (!is_array($ids) || count($ids) === 0) {
    header('Location: list.php');
    exit;
}

// obtener detalles de productos
$ids_int = array_values(array_filter(array_map('intval', $ids), fn($v)=> $v>0));
if (count($ids_int) === 0) {
    header('Location: list.php');
    exit;
}
$placeholders = rtrim(str_repeat('?,', count($ids_int)), ',');
$sql = "SELECT id, nombre, precio FROM productos WHERE id IN ($placeholders)";
$stmt = $pdo->prepare($sql);
$stmt->execute($ids_int);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// cargar clientes para selección
$cl = $pdo->query("SELECT id, nombre, email FROM clientes ORDER BY nombre");
$clientes = $cl->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<div class="card">
  <h2>Crear factura — seleccionar cliente</h2>

  <form action="store_invoice.php" method="POST">
    <label>Cliente</label>
    <select name="cliente_id" required>
      <option value="">-- Selecciona cliente --</option>
      <?php foreach($clientes as $c): ?>
        <option value="<?php echo $c['id']; ?>">
          <?php echo htmlspecialchars($c['nombre'] . ' — ' . $c['email']); ?>
        </option>
      <?php endforeach; ?>
    </select>

    <h3 style="margin-top:12px">Resumen de productos</h3>
    <table class="table">
      <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th></tr></thead>
      <tbody>
        <?php foreach($items as $it): 
            $id = $it['id'];
            $qty = isset($qtys[$id]) ? max(1, intval($qtys[$id])) : 1;
        ?>
          <tr>
            <td><?php echo htmlspecialchars($it['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo number_format($it['precio'],2,',','.'); ?></td>
            <td><?php echo $qty; ?></td>
          </tr>

          <!-- reenviar detalle al store_invoice -->
          <input type="hidden" name="ids[]" value="<?php echo $id; ?>">
          <input type="hidden" name="qty[<?php echo $id; ?>]" value="<?php echo $qty; ?>">
        <?php endforeach; ?>
      </tbody>
    </table>

    <div style="margin-top:12px;">
      <button class="btn btn-primary" type="submit">Crear factura y guardar items</button>
      <a class="btn btn-ghost" href="list.php">Cancelar</a>
    </div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
