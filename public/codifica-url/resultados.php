<?php
$q = $_GET['q'] ?? '';
$cat = $_GET['cat'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados</title>    
</head>
<body>
    Busqueda: <?php echo $q; ?>
</body>
</html>