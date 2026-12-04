<?php
session_start();
$errores = $_SESSION['errores'] ?? [];
unset($_SESSION['errores']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>
    <h1>Formulario</h1>

    <?php if ($errores): ?>
        <ul>
            <?php foreach ($errores as $mensaje): ?>
                <li><font color="red"><?php echo htmlspecialchars($mensaje) ?></li></font>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="procesar.php">
        <p>
            <label for="correo">Correo electrónico</label>
            <br>
            <input type="text" id="correo" name="correo">
        </p>
        <p>
            <label for="clave">Clave numérica</label>
            <br>
            <input type="text" id="clave" name="clave">
        </p>
        <p>
            <button type="submit">Enviar</button>
        </p>
    </form>
</body>
</html>
