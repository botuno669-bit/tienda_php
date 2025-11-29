<?php
include 'includes/header.php';
?>
<div class="card">
  <h2>Nuevo cliente</h2>

  <form action="store_cliente.php" method="POST">
    <div class="form-row">
      <div class="field">
        <label>Nombre</label>
        <input type="text" name="nombre" required>
      </div>

      <div class="field">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
    </div>

    <div style="margin-top:12px;">
      <button class="btn btn-primary" type="submit">Guardar cliente</button>
      <a class="btn btn-ghost" href="clientes.php">Cancelar</a>
    </div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
