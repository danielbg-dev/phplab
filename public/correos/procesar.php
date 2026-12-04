<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    exit;
}

$errores = [];

$correoCrudo = trim((string) filter_input(INPUT_POST, 'correo', FILTER_UNSAFE_RAW));
$claveCruda = trim((string) filter_input(INPUT_POST, 'clave', FILTER_UNSAFE_RAW));

$correo = null;
if ($correoCrudo === '') {
    $errores[] = 'El correo electrónico es obligatorio.';
} else {
    $correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
    if ($correo === false || $correo === null) {
        $errores[] = 'El formato del correo electrónico no es válido.';
    }
}

$clave = null;
if ($claveCruda === '') {
    $errores[] = 'La clave numérica es obligatoria.';
} else {
    $clave = filter_input(INPUT_POST, 'clave', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($clave === false || $clave === null) {
        $errores[] = 'La clave numérica debe ser un entero positivo.';
    }
}

if ($errores) {
    $_SESSION['errores'] = $errores;
    header('Location: form.php');
    exit;
}

$_SESSION['datos'] = ['correo' => $correo, 'clave' => $clave];
header('Location: resultado.php');
exit;
