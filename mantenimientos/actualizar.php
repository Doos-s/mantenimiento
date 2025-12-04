<?php
include '../config/db.php';

$id = $_POST['id'];
$equipo_id = $_POST['equipo_id'];
$tipo = $_POST['tipo'];
$descripcion = $_POST['descripcion'];
$fecha = $_POST['fecha'];
$tecnico = $_POST['tecnico'];
$costo = $_POST['costo'];
$recomendaciones = $_POST['recomendaciones'];

$sql = "UPDATE mantenimientos 
        SET equipo_id='$equipo_id',
            tipo='$tipo',
            descripcion='$descripcion',
            fecha='$fecha',
            tecnico='$tecnico',
            costo='$costo',
            recomendaciones='$recomendaciones'
        WHERE id=$id";

$conexion->query($sql);

header("Location: index.php");
exit;
