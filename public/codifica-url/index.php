<?php
$q = null;
$cat = null;

if (isset($_GET['q'])) {
    $q = $_GET['q'] ?? '';
}

if (isset($_GET['cat']) && !empty($q)) {
    $cat = $_GET['cat'] ?? 'general';
}

$url = "./index.php";
if (!empty($q) && !empty($cat)){
    $url .= "?q=" . $q . "&cat=" . $cat;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar</title>
</head>
<body>
<h1>Búsqueda</h1>

<form action="./index.php" method="GET">
    <label>Buscar:</label>
    <br>
    <input type="text" name="q" size="80">
    
    <br><br>

    <label>Categoría:</label>
    <br>
    <select name="cat">
        <option value="">- Seleccione una opcion -</option>
        <option value="">General</option>
        <option value="1">Categoría #1</option>
        <option value="2">Categoría #2</option>
        <option value="3">Categoría #3</option>
    </select>

    <br><br>
    <button type="submit">Buscar</button>
    &nbsp;
    <button type="reset">Cancelar</button>    
</form>


<h2>Ver Resultados</h2>
<?php 
echo "<a href='$url'>Ver resultados</a>"; 
echo "<br><br>";
echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
?>

</body>
</html>
<h1>