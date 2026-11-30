<?php
$q      = $_GET['q'] ?? '';
$cat    = $_GET['cat'] ?? 'general';
$page   = (int)($_GET['page'] ?? 1);

# $url = "/resultados.php?q=" . $q . "&cat=" . $cat . "&page=" . $page;
# echo "<a href='$url'>Ver resultados</a>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar</title>
</head>
<body>
<h1>Buscar</h1>
<input type="text" size="80">
</body>
</html>
<h1>