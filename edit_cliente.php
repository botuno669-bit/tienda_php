<?php
include 'conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: clientes.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = :id");
$stmt->execute([':id' => $id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$c) {
    die('Cliente no encontrado');
}

include 'includes/header.php';
?>
<div class="card">
  <h2>Editar cliente</h2>

  <form action="update_cliente.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
    <div class="form-row">
      <div class="field">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'); ?>" required>
      </div>

      <div class="field">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($c['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
      </div>
    </div>

    <div style="margin-top:12px;">
      <button class="btn btn-primary" type="submit">Actualizar</button>
      <a class="btn btn-ghost" href="clientes.php">Cancelar</a>
    </div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
