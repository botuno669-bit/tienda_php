<?php
include "conexion.php";
$stmt = $pdo->query("SELECT id, nombre FROM categorias ORDER BY nombre");
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
include 'includes/header.php';
?>
<div class="card">
  <h2>Nuevo producto</h2>

  <form action="store.php" method="POST">
    <div class="form-row">
      <div class="field">
        <label>Nombre</label>
        <input type="text" name="nombre" required>
      </div>

      <div class="field">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" required>
      </div>
    </div>

    <div class="form-row">
      <div class="field">
        <label>Categoría</label>
        <select name="categoria_id" required>
          <option value="">-- Selecciona --</option>
          <?php foreach($categorias as $c): ?>
            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="row">
      <button class="btn btn-primary" type="submit">Guardar</button>
      <a class="btn btn-ghost" href="list.php">Cancelar</a>
    </div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
