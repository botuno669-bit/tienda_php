<?php
// delete.php
include "conexion.php";

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}

try {
    // usar transacción para mantener integridad
    $pdo->beginTransaction();

    // 1) obtener facturas afectadas por este producto (si las hay)
    $stmt = $pdo->prepare("SELECT DISTINCT factura_id FROM detalle_factura WHERE producto_id = :id");
    $stmt->execute([':id' => $id]);
    $facturas = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // 2) borrar las líneas de detalle que referencian el producto
    $delDetalle = $pdo->prepare("DELETE FROM detalle_factura WHERE producto_id = :id");
    $delDetalle->execute([':id' => $id]);

    // 3) recalcular total para cada factura afectada (si existe)
    $updTotal = $pdo->prepare("
        UPDATE facturas
        SET total = COALESCE((
            SELECT SUM(total) FROM detalle_factura WHERE factura_id = :f
        ), 0)
        WHERE id = :f
    ");
    foreach ($facturas as $f) {
        // asegurarse de que f sea entero
        $fid = (int)$f;
        $updTotal->execute([':f' => $fid]);
    }

    // 4) borrar el producto
    $delProd = $pdo->prepare("DELETE FROM productos WHERE id = :id");
    $delProd->execute([':id' => $id]);

    $pdo->commit();

    header('Location: list.php');
    exit;
} catch (PDOException $e) {
    // revertir si hay error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // Mensaje claro para depuración; puedes cambiar a un log en producción
    die('Error al eliminar producto: ' . $e->getMessage());
}
