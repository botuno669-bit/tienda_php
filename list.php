<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT * FROM productos ORDER BY creado_en DESC");
$productos = $stmt->fetchAll();
?>

<h2>Productos</h2>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th><th>Nombre</th><th>Precio</th><th>Creado</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($productos)): ?>
        <tr><td colspan="5">No hay productos</td></tr>
    <?php else: ?>
        <?php foreach ($productos as $p): ?>
        <tr>
            <td><?php echo htmlspecialchars($p['id']); ?></td>
            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
            <td><?php echo htmlspecialchars(number_format((float)$p['precio'], 2, '.', ',')); ?></td>
            <td><?php echo htmlspecialchars($p['creado_en']); ?></td>
            <td>
                <a class="btn btn-sm btn-warning" href="<?php echo BASE_URL; ?>/edit.php?id=<?php echo $p['id']; ?>">Editar</a>
                <a class="btn btn-sm btn-danger" href="<?php echo BASE_URL; ?>/delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Eliminar este producto?');">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
