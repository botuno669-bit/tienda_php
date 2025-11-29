<?php
// edit.php
include "conexion.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}

// Obtener producto
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) {
    die('Producto no encontrado');
}

// Obtener categorías
$stmt2 = $pdo->query("SELECT id, nombre FROM categorias ORDER BY nombre");
$categorias = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Editar producto</title>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="card">
<h2>Editar producto</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($p['precio'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

    <label>Categoría:</label>
    <select name="categoria_id" required>
        <option value="">-- Selecciona --</option>
        <?php foreach($categorias as $c): ?>
            <option value="<?php echo $c['id']; ?>" <?php echo ($p['categoria_id'] == $c['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Actualizar</button>
</form>

<p><a href="list.php">Volver a la lista</a></p>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
