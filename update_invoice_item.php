<?php
include 'conexion.php';

$item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$cantidad = max(1, intval($_POST['cantidad'] ?? 1));

if (!$item_id) {
    header('Location: list.php');
    exit;
}

try {
    // obtener item y factura
    $stmt = $pdo->prepare("SELECT factura_id, producto_id FROM detalle_factura WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$item) throw new Exception('Línea no encontrada.');

    $pstmt = $pdo->prepare("SELECT precio FROM productos WHERE id = :id LIMIT 1");
    $pstmt->execute([':id' => $item['producto_id']]);
    $prod = $pstmt->fetch(PDO::FETCH_ASSOC);
    if (!$prod) throw new Exception('Producto no encontrado.');

    $precio = (float)$prod['precio'];
    $lineTotal = round($precio * $cantidad, 2);

    $upd = $pdo->prepare("UPDATE detalle_factura SET cantidad = :q, total = :t WHERE id = :id");
    $upd->execute([':q' => $cantidad, ':t' => $lineTotal, ':id' => $item_id]);

    // recalcular total factura
    $stmt = $pdo->prepare("SELECT SUM(total) FROM detalle_factura WHERE factura_id = :f");
    $stmt->execute([':f' => $item['factura_id']]);
    $sum = (float)$stmt->fetchColumn();
    $upfact = $pdo->prepare("UPDATE facturas SET total = :total WHERE id = :id");
    $upfact->execute([':total' => number_format($sum, 2, '.', ''), ':id' => $item['factura_id']]);

    header('Location: edit_invoice.php?id=' . $item['factura_id']);
    exit;
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}
