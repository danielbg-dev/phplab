<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>
    <h1>Iniciar sesión</h1>
    <?php if (isset($_GET['expirada'])):?>
        <p>
            <font color="red">
            Tu sesión expiró por inactividad
            </font>
        </p>
    <?php endif; ?>
    <form method="GET">
        <label>Correo electrónico</label>
        <br>
        <input type="text" size="40">

        <br><br>
        <label>Contraseña</label>        
        <br>
        <input type="password" size="40">
    </form>
    <br>
    <a href="./dashboard.php">[Ir al dashboard...]</a>    
</body>
</html>