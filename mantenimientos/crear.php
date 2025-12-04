<?php
include '../config/db.php';
$equipos = $conexion->query("SELECT * FROM equipos ORDER BY nombre_equipo");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Mantenimiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<h2 class="mb-4">Registrar Mantenimiento</h2>

<form action="guardar.php" method="POST" class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Equipo</label>
        <select name="equipo_id" class="form-select" required>
            <option value="" disabled selected>Seleccione equipo</option>
            <?php while ($eq = $equipos->fetch_assoc()): ?>
            <option value="<?= $eq['id'] ?>"><?= $eq['nombre_equipo'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Tipo de mantenimiento</label>
        <select name="tipo" class="form-select" required>
            <option value="preventivo">Preventivo</option>
            <option value="correctivo">Correctivo</option>
        </select>
    </div>

    <div class="col-md-12">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" required></textarea>
    </div>

    <div class="col-md-4">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Técnico</label>
        <input type="text" name="tecnico" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Costo (S/)</label>
        <input type="number" step="0.01" name="costo" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label class="form-label">Recomendaciones</label>
        <textarea name="recomendaciones" class="form-control"></textarea>
    </div>

    <div class="col-12">
        <button class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
</body>
</html>
