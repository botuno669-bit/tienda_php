<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die('ID inválido');
}

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
    die('Producto no encontrado');
}
?>

<h2>Editar producto</h2>

<form action="<?php echo BASE_URL; ?>/update.php" method="POST" class="mt-3">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($p['id']); ?>">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required maxlength="100" value="<?php echo htmlspecialchars($p['nombre']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" name="precio" class="form-control" required step="0.01" min="0" value="<?php echo htmlspecialchars($p['precio']); ?>">
    </div>
    <button class="btn btn-primary">Actualizar</button>
    <a href="<?php echo BASE_URL; ?>/list.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
