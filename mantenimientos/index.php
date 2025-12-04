<?php
include '../config/db.php';

// Obtener mantenimientos con datos del equipo
$sql = "SELECT m.*, e.nombre_equipo, e.marca, e.modelo 
        FROM mantenimientos m
        LEFT JOIN equipos e ON m.equipo_id = e.id
        ORDER BY m.fecha ASC";
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mantenimientos - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Gestión de Mantenimientos</h2>

    <div>

        <a href="/mantenimiento/index.php" class="btn btn-secondary">Volver</a>



        <!-- ➕ Nuevo mantenimiento -->
        <a href="crear.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Mantenimiento
        </a>
    </div>

</div>


<div class="table-responsive">
<table class="table table-hover table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>Equipo</th>
            <th>Tipo</th>
            <th>Fecha</th>
            <th>Técnico</th>
            <th>Costo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td>
                <strong><?= $row['nombre_equipo'] ?></strong><br>
                <small class="text-muted"><?= $row['marca'] ?> - <?= $row['modelo'] ?></small>
            </td>
            <td><span class="badge bg-primary"><?= ucfirst($row['tipo']) ?></span></td>
            <td><?= date("d/m/Y", strtotime($row['fecha'])) ?></td>
            <td><?= $row['tecnico'] ?></td>
            <td>S/ <?= number_format($row['costo'], 2) ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a onclick="return confirm('¿Eliminar mantenimiento?')" 
                   href="eliminar.php?id=<?= $row['id'] ?>" 
                   class="btn btn-sm btn-danger">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

</body>
</html>
