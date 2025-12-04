<?php
include '../config/db.php';

$id = $_GET['id'];

$sql = "DELETE FROM equipos WHERE id=$id";

if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error al eliminar: " . $conexion->error;
}
