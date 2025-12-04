<?php
include '../config/db.php';

$equipo_id = $_POST['equipo_id'];
$tipo = $_POST['tipo'];
$descripcion = $_POST['descripcion'];
$fecha = $_POST['fecha'];
$tecnico = $_POST['tecnico'];
$costo = $_POST['costo'];
$recomendaciones = $_POST['recomendaciones'];

$sql = "INSERT INTO mantenimientos (equipo_id, tipo, descripcion, fecha, tecnico, costo, recomendaciones)
        VALUES ('$equipo_id', '$tipo', '$descripcion', '$fecha', '$tecnico', '$costo', '$recomendaciones')";

$conexion->query($sql);

header("Location: index.php");
exit;
