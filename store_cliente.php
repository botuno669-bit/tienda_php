<?php
include 'conexion.php';
include 'includes/header.php';

$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');

$errors = [];

if ($nombre === '') {
    $errors[] = 'El nombre es obligatorio.';
}
if ($email === '') {
    $errors[] = 'El email es obligatorio.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email inválido.';
}

// verificar email único
if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        $errors[] = 'El email ya está registrado.';
    }
}

if (!empty($errors)) {
    echo '<div class="card">';
    echo '<h3>Errores</h3><ul>';
    foreach($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
    echo '</ul><div style="margin-top:12px;"><a class="btn btn-ghost" href="create_cliente.php">Volver</a></div></div>';
    include 'includes/footer.php';
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO clientes (nombre, email) VALUES (:n, :e)");
    $stmt->execute([':n' => $nombre, ':e' => $email]);
    header('Location: clientes.php');
    exit;
} catch (PDOException $ex) {
    echo '<div class="card"><h3>Error</h3><p>' . htmlspecialchars($ex->getMessage()) . '</p></div>';
    include 'includes/footer.php';
    exit;
}
