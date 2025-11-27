<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';
?>
<h2>Nuevo producto</h2>

<form action="<?php echo BASE_URL; ?>/store.php" method="POST" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required maxlength="100">
    </div>
    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" name="precio" class="form-control" required step="0.01" min="0">
    </div>
    <button class="btn btn-primary">Guardar</button>
    <a href="<?php echo BASE_URL; ?>/list.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
