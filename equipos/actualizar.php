<?php
include '../config/db.php';

$id = $_POST['id'];

$sql = "UPDATE equipos SET
        nombre_equipo='{$_POST['nombre_equipo']}',
        tipo='{$_POST['tipo']}',
        marca='{$_POST['marca']}',
        modelo='{$_POST['modelo']}',
        serie='{$_POST['serie']}',
        ubicacion='{$_POST['ubicacion']}',
        estado='{$_POST['estado']}'
        WHERE id=$id";

if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
