<?php
include "../seguridad_admin.php";
include "../config/db.php";

$nombre = $_POST['nombre'];
$usuario = $_POST['usuario'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$rol = $_POST['rol'];

$sql = "INSERT INTO usuarios(nombre, usuario, password, rol)
        VALUES('$nombre', '$usuario', '$password', '$rol')";

$conexion->query($sql);

header("Location: index.php");
?>
