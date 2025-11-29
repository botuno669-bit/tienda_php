<?php
include 'conexion.php';
include 'includes/header.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');

$errors = [];
if (!$id) $errors[] = 'ID inválido.';
if ($nombre === '') $errors[] = 'El nombre es obligatorio.';
if ($email === '') {
    $errors[] = 'El email es obligatorio.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email inválido.';
}

if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = :email AND id != :id LIMIT 1");
    $stmt->execute([':email' => $email, ':id' => $id]);
    if ($stmt->fetch()) {
        $errors[] = 'El email ya está en uso por otro cliente.';
    }
}

if (!empty($errors)) {
    echo '<div class="card"><h3>Errores</h3><ul>';
    foreach($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
    echo '</ul><div style="margin-top:12px;"><a class="btn btn-ghost" href="edit_cliente.php?id=' . htmlspecialchars($id) . '">Volver</a></div></div>';
    include 'includes/footer.php';
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE clientes SET nombre = :n, email = :e WHERE id = :id");
    $stmt->execute([':n' => $nombre, ':e' => $email, ':id' => $id]);
    header('Location: clientes.php');
    exit;
} catch (PDOException $ex) {
    echo '<div class="card"><h3>Error</h3><p>' . htmlspecialchars($ex->getMessage()) . '</p></div>';
    include 'includes/footer.php';
    exit;
}
