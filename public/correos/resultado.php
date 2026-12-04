<?php
session_start();

if (!isset($_SESSION['datos'])) {
    header('Location: form.php');
    exit;
}

$datos = $_SESSION['datos'];
unset($_SESSION['datos']);

$correo = mb_strtolower($datos['correo']);
$clave = str_pad((string)$datos['clave'], 8, '0', STR_PAD_LEFT);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Resultado</h1>
    <p>Correo electrónico: <?php echo htmlspecialchars($correo) ?></p>
    <p>Clave numérica: <?php echo htmlspecialchars($clave) ?></p>
    <p><a href="form.php">Volver al formulario</a></p>
</body>
</html>
