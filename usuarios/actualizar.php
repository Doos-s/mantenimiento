<?php
include "../seguridad_admin.php";
include "../config/db.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$usuario = $_POST['usuario'];
$rol = $_POST['rol'];

if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conexion->query("UPDATE usuarios SET 
        nombre='$nombre', usuario='$usuario', password='$password', rol='$rol'
        WHERE id=$id
    ");
} else {
    $conexion->query("UPDATE usuarios SET 
        nombre='$nombre', usuario='$usuario', rol='$rol'
        WHERE id=$id
    ");
}

header("Location: index.php");
?>
