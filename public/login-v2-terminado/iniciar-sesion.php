<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

# Recibe los datos y valida
$email_recibido = filter_input(INPUT_POST, 'usr_email', FILTER_VALIDATE_EMAIL);
$password_recibido = $_POST['usr_password'] ?? '';

if ($email_recibido === false || empty($password_recibido)) {
    $_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $_POST['usr_email'];
    header('Location: login-form.php');
    exit;    
}

# Aqui realiza la validacion de credenciales contra la base de datos
# Primero la consulta de la cuenta por el email
# Segundo, verificar la contraseña con password_verify()

# Establecer la conexión
$dsn = 'pgsql:host=postgres-18-phplab;port=5432;dbname=notas';
$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

# 1: Consulta preparada para buscar SOLAMENTE POR EL LOGIN:
$stmt = $pdo->prepare("SELECT id_usuario, passwd FROM usuario WHERE email = :email LIMIT 1");
$stmt->execute(['email' => $email_recibido]);

$registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);
if ($registro_usuario && password_verify($password_recibido, $registro_usuario['passwd'])) {
    session_start();
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $registro_usuario['id'];

    header('Location:./dashboard.php');
    exit;
} 

$_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $_POST['usr_email'];
header('Location: login-form.php');
exit;    

?>

