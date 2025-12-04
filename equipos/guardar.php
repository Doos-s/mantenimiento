<?php
include '../config/db.php';

$nombre = $_POST['nombre_equipo'];
$tipo = $_POST['tipo'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$serie = $_POST['serie'];
$ubicacion = $_POST['ubicacion'];
$estado = $_POST['estado'];

$sql = "INSERT INTO equipos 
        (nombre_equipo, tipo, marca, modelo, serie, ubicacion, estado, fecha_registro)
        VALUES 
        ('$nombre', '$tipo', '$marca', '$modelo', '$serie', '$ubicacion', '$estado', NOW())";

if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
