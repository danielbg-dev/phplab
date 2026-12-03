<?php
session_start();

// Sin nombre en sesión (acceso directo): regresar al formulario
if (empty($_SESSION['comentario'])) {
    header('Location: form.php');
    exit;
}

$comentario = $_SESSION['comentario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gracias por tu comentario</title>
</head>
<body>
    <h1>Gracias por tu comentario</h1>
    <p><?php echo $comentario; ?></p>
    <p><a href="form.php">Regresar al formulario</a></p>
</body>
</html>
