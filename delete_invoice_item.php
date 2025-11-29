<?php
include 'conexion.php';

$item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$factura_id = filter_input(INPUT_POST, 'factura_id', FILTER_VALIDATE_INT);

if (!$item_id || !$factura_id) {
    header('Location: list.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $del = $pdo->prepare("DELETE FROM detalle_factura WHERE id = :id");
    $del->execute([':id' => $item_id]);

    $stmt = $pdo->prepare("SELECT SUM(total) FROM detalle_factura WHERE factura_id = :f");
    $stmt->execute([':f' => $factura_id]);
    $sum = (float)$stmt->fetchColumn();

    $up = $pdo->prepare("UPDATE facturas SET total = :total WHERE id = :id");
    $up->execute([':total' => number_format($sum, 2, '.', ''), ':id' => $factura_id]);

    $pdo->commit();
    header('Location: edit_invoice.php?id=' . $factura_id);
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    die('Error: ' . $e->getMessage());
}
