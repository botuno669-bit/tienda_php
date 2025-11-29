<?php
include 'conexion.php';

$stmt = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<div class="card">
  <div class="row">
    <h1 style="margin:0">Clientes</h1>
    <div class="right small"><?= count($clientes) ?> registrados</div>
  </div>

  <div style="margin-top:12px; display:flex; justify-content:flex-end; gap:8px;">
    <a class="btn btn-primary" href="create_cliente.php">Nuevo cliente</a>
  </div>

  <table class="table" style="margin-top:12px;">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Email</th>
        <th style="width:180px">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($clientes as $c): ?>
      <tr>
        <td><?php echo htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($c['email'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td>
          <a class="btn btn-ghost" href="edit_cliente.php?id=<?php echo $c['id']; ?>">Editar</a>
          <form action="delete_cliente.php" method="POST" style="display:inline">
            <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
            <button class="btn btn-danger" type="submit" onclick="return confirm('¿Eliminar cliente?')">Eliminar</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (count($clientes) === 0): ?>
      <tr><td colspan="3"><em>No hay clientes registrados.</em></td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
