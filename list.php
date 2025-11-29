<?php
include "conexion.php";
$stmt = $pdo->query("SELECT p.*, c.nombre AS categoria_nombre
                     FROM productos p
                     LEFT JOIN categorias c ON p.categoria_id = c.id
                     ORDER BY p.id DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
include 'includes/header.php';
?>
<div class="card">
  <div class="row">
    <h1 style="margin:0">Productos</h1>
    <div class="right small"><?= count($productos) ?> en inventario</div>
  </div>

  <!-- tabla / grid de productos con selección -->
  <table class="table">
    <thead>
      <tr>
        <th style="width:48px">#</th>
        <th>Producto</th>
        <th>Precio</th>
        <th>Categoría</th>
        <th style="width:110px">Cantidad</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($productos as $p): ?>
      <tr>
        <td style="text-align:center">
          <input class="select-invoice" data-id="<?php echo $p['id']; ?>" type="checkbox" />
        </td>
        <td><?php echo htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars(number_format((float)$p['precio'], 2, ',', '.'), ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($p['categoria_nombre'] ?? 'Sin categoría', ENT_QUOTES, 'UTF-8'); ?></td>
        <td>
          <input class="qty-input" data-id="<?php echo $p['id']; ?>" type="number" min="1" value="1" style="width:72px; padding:6px; border-radius:6px; border:1px solid #e8eefc;">
        </td>
        <td>
          <a class="btn btn-ghost" href="edit.php?id=<?php echo $p['id']; ?>">Editar</a>
          <form action="delete.php" method="POST" style="display:inline">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            <button class="btn btn-danger" type="submit" onclick="return confirm('¿Eliminar producto?')">Eliminar</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div style="margin-top:12px; display:flex; gap:8px; justify-content:flex-end">
    <!-- botón que crea el POST dinámico y abre el flujo para elegir cliente y crear factura -->
    <button class="btn btn-primary" onclick="generateInvoice()">Generar factura</button>
    <a class="btn btn-ghost" href="create.php">Nuevo producto</a>
  </div>
</div>

<script>
function generateInvoice() {
  const checked = Array.from(document.querySelectorAll('.select-invoice:checked')).map(el => el.dataset.id);
  if (checked.length === 0) {
    alert('Selecciona al menos un producto para generar la factura.');
    return;
  }

  const form = document.createElement('form');
  form.method = 'POST';
  // ahora vamos al punto donde se selecciona cliente para la factura
  form.action = 'create_invoice.php';
  form.target = '_blank';

  checked.forEach(id => {
    const idsInput = document.createElement('input');
    idsInput.type = 'hidden';
    idsInput.name = 'ids[]';
    idsInput.value = id;
    form.appendChild(idsInput);

    const qtyEl = document.querySelector('.qty-input[data-id="' + id + '"]');
    const qtyVal = qtyEl ? Math.max(1, parseInt(qtyEl.value) || 1) : 1;
    const qtyInput = document.createElement('input');
    qtyInput.type = 'hidden';
    qtyInput.name = 'qty[' + id + ']';
    qtyInput.value = qtyVal;
    form.appendChild(qtyInput);
  });

  document.body.appendChild(form);
  form.submit();
  document.body.removeChild(form);
}
</script>

<?php include 'includes/footer.php'; ?>
