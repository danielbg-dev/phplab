<?php
session_start();

$saldo = filter_input(INPUT_GET, 'saldo', FILTER_VALIDATE_FLOAT);
if ($saldo !== false) {
    $_SESSION['saldo'] = $saldo;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba</title>
</head>
<body>
    <h1>Pruebas 02</h1>    
    <p>
        El saldo actual es: <?php echo $saldo; ?>
    </p>
</body>
</html>
