<?php
$conexion = new mysqli("localhost", "root", "", "mantenimiento_db");

if ($conexion->connect_errno) {
    die("Error al conectar: " . $conexion->connect_error);
}
?>
