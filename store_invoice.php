<?php
include 'conexion.php';

$cliente_id = filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT);
$ids = $_POST['ids'] ?? [];
$qtys = $_POST['qty'] ?? [];

if (!$cliente_id) {
    die('Cliente inválido.');
}

// verificar cliente
$stmt = $pdo->prepare("SELECT id FROM clientes WHERE id = :id");
$stmt->execute([':id' => $cliente_id]);
if (!$stmt->fetch()) {
    die('Cliente no encontrado.');
}

try {
    $pdo->beginTransaction();

    // crear factura con total 0 inicialmente
    $stmt = $pdo->prepare("INSERT INTO facturas (cliente_id, fecha, total) VALUES (:c, NOW(), 0)");
    $stmt->execute([':c' => $cliente_id]);
    $factura_id = (int)$pdo->lastInsertId();

    // insertar detalles (si vienen)
    $total = 0.0;
    foreach ($ids as $rawId) {
        $pid = (int)$rawId;
        if ($pid <= 0) continue;
        $qty = isset($qtys[$pid]) ? max(1, intval($qtys[$pid])) : 1;

        $pstmt = $pdo->prepare("SELECT precio FROM productos WHERE id = :id LIMIT 1");
        $pstmt->execute([':id' => $pid]);
        $prod = $pstmt->fetch(PDO::FETCH_ASSOC);
        if (!$prod) continue;

        $precio = (float)$prod['precio'];
        $lineTotal = round($precio * $qty, 2);

        $stmt2 = $pdo->prepare("INSERT INTO detalle_factura (factura_id, producto_id, cantidad, precio_unitario, total) VALUES (:f,:p,:q,:u,:t)");
        $stmt2->execute([
            ':f' => $factura_id,
            ':p' => $pid,
            ':q' => $qty,
            ':u' => $precio,
            ':t' => $lineTotal
        ]);

        $total += $lineTotal;
    }

    // actualizar total de factura
    $stmt = $pdo->prepare("UPDATE facturas SET total = :total WHERE id = :id");
    $stmt->execute([':total' => number_format($total, 2, '.', ''), ':id' => $factura_id]);

    $pdo->commit();

    header('Location: edit_invoice.php?id=' . $factura_id);
    exit;
} catch (PDOException $e) {
    $pdo->rollBack();
    die('Error al crear factura: ' . $e->getMessage());
}
