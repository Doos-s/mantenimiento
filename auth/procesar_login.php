<?php
session_start();
include "../config/db.php";

$usuario = $_POST['usuario'];
$password = $_POST['password'];


$sql = "SELECT * FROM usuarios WHERE usuario='$usuario' LIMIT 1";
$result = $conexion->query($sql);

if ($result->num_rows == 0) {
    header("Location: login.php?error=Usuario no encontrado");
    exit();
}

$user = $result->fetch_assoc();

if (md5($password) !== $user['password']) {
    header("Location: login.php?error=Contraseña incorrecta");
    exit();
}


$_SESSION['id'] = $user['id'];
$_SESSION['usuario'] = $user['usuario'];
$_SESSION['rol'] = $user['rol'];

header("Location: ../index.php");
exit();
