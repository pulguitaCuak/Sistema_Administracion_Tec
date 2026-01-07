<?php
session_start();
require '../conex.php';

$usuario = $_POST['usuario'];
$password = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE user_usuario = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario]);
$usuarioDB = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuarioDB && $password === $usuarioDB['pass_usuario']) {
    // Cambié 'id_usuario' por 'id' según tu tabla
    $_SESSION['id_usuario'] = $usuarioDB['id'];
    $_SESSION['nombre_usuario'] = $usuarioDB['nombre_usuario'];
    $_SESSION['cargo_usuario'] = $usuarioDB['cargo_usuario'];

    header("Location: ../index.php");
    exit();
} else {
    $_SESSION['error'] = "Usuario o contraseña incorrectos.";
    header("Location: login.php");
    exit();
}
