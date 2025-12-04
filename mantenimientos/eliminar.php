<?php
include '../config/db.php';
$id = $_GET['id'];

$conexion->query("DELETE FROM mantenimientos WHERE id=$id");

header("Location: index.php");
exit;
