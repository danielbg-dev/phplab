<?php
session_start();

// Solo se acepta POST; cualquier otro acceso regresa al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$recibido = trim($_POST['comentario'] ?? '');
if (empty($recibido)) {
    $_SESSION['error']  = 'El comentario es obligatorio';
    $_SESSION['previo'] = $recibido;
    header('Location: form.php');
    exit;
}

$comentario = strip_tags($recibido, ['p', 'b', 'br', 'i', 'br', 'ul', 'ol', 'li']);

if($comentario !== $recibido) {
    $_SESSION['error']  = 'Solo se permiten las etiquetas enlistadas';
    $_SESSION['previo'] = $recibido;
    header('Location: form.php');
    exit;
}

/*if (!$valido) {
    $_SESSION['error']  = 'El nombre no es válido.';
    $_SESSION['previo'] = $nombre;
    header('Location: form.php');
    exit;
}*/

$_SESSION['comentario'] = $comentario;
header('Location: resultado.php');
exit;
