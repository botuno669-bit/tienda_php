<?php
include 'conexion.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: clientes.php');
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: clientes.php');
    exit;
} catch (PDOException $ex) {
    include 'includes/header.php';
    echo '<div class="card"><h3>Error</h3><p>' . htmlspecialchars($ex->getMessage()) . '</p></div>';
    include 'includes/footer.php';
    exit;
}
