<?php
include '../config/db.php';

$id = $_GET['id'];

$sql = "SELECT m.*, e.nombre_equipo, e.marca, e.modelo
        FROM mantenimientos m
        LEFT JOIN equipos e ON m.equipo_id=e.id
        WHERE m.id=$id";

$m = $conexion->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalle Mantenimiento</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h2 class="mb-4">Detalle del Mantenimiento</h2>

<div class="card shadow p-4">

    <h4><?= $m['nombre_equipo'] ?> (<?= $m['marca'] ?> - <?= $m['modelo'] ?>)</h4>
    <hr>

    <p><strong>Tipo:</strong> <?= ucfirst($m['tipo']) ?></p>
    <p><strong>Fecha:</strong> <?= $m['fecha'] ?></p>
    <p><strong>Técnico:</strong> <?= $m['tecnico'] ?></p>
    <p><strong>Costo:</strong> S/ <?= number_format($m['costo'],2) ?></p>

    <p><strong>Descripción:</strong><br><?= nl2br($m['descripcion']) ?></p>
    <p><strong>Recomendaciones:</strong><br><?= nl2br($m['recomendaciones']) ?></p>

</div>

<div class="mt-3 d-flex gap-2">

   
    <a href="index.php" class="btn btn-secondary">Volver</a>

   
    <a href="pdf_mantenimiento.php?id=<?= $id ?>" 
       class="btn btn-danger" 
       target="_blank">
         Descargar PDF
    </a>

</div>

</body>
</html>
