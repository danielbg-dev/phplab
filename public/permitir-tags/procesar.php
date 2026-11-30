<?php
session_start();

// Solo se acepta POST; cualquier otro acceso regresa al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$comentario = trim($_POST['comentario'] ?? '');

/*if (!$valido) {
    $_SESSION['error']  = 'El nombre no es válido.';
    $_SESSION['previo'] = $nombre;
    header('Location: form.php');
    exit;
}*/

$_SESSION['comentario'] = $comentario;
header('Location: resultado.php');
exit;
