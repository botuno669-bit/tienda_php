<?php
include 'conexion.php';

$factura_id = filter_input(INPUT_POST, 'factura_id', FILTER_VALIDATE_INT);
$producto_id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
$cantidad = max(1, intval($_POST['cantidad'] ?? 1));

if (!$factura_id || !$producto_id) {
    header('Location: list.php');
    exit;
}

try {
    $pdo->beginTransaction();

    // obtener precio producto
    $pstmt = $pdo->prepare("SELECT precio FROM productos WHERE id = :id LIMIT 1");
    $pstmt->execute([':id' => $producto_id]);
    $prod = $pstmt->fetch(PDO::FETCH_ASSOC);
    if (!$prod) throw new Exception('Producto no encontrado.');

    $precio = (float)$prod['precio'];
    $lineTotal = round($precio * $cantidad, 2);

    // si ya existe la línea para ese producto en la factura, sumar cantidad
    $stmt = $pdo->prepare("SELECT id, cantidad FROM detalle_factura WHERE factura_id = :f AND producto_id = :p LIMIT 1");
    $stmt->execute([':f' => $factura_id, ':p' => $producto_id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $newQty = $existing['cantidad'] + $cantidad;
        $newTotal = round($precio * $newQty, 2);
        $upd = $pdo->prepare("UPDATE detalle_factura SET cantidad = :q, total = :t WHERE id = :id");
        $upd->execute([':q' => $newQty, ':t' => $newTotal, ':id' => $existing['id']]);
    } else {
        $ins = $pdo->prepare("INSERT INTO detalle_factura (factura_id, producto_id, cantidad, precio_unitario, total) VALUES (:f,:p,:q,:u,:t)");
        $ins->execute([':f' => $factura_id, ':p' => $producto_id, ':q' => $cantidad, ':u' => $precio, ':t' => $lineTotal]);
    }

    // recalcular total de factura
    $stmt = $pdo->prepare("SELECT SUM(total) AS suma FROM detalle_factura WHERE factura_id = :f");
    $stmt->execute([':f' => $factura_id]);
    $sum = (float)($stmt->fetchColumn() ?? 0);
    $upd2 = $pdo->prepare("UPDATE facturas SET total = :total WHERE id = :id");
    $upd2->execute([':total' => number_format($sum, 2, '.', ''), ':id' => $factura_id]);

    $pdo->commit();
    header('Location: edit_invoice.php?id=' . $factura_id);
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    die('Error: ' . $e->getMessage());
}
