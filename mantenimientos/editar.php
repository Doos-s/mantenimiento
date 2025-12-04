<?php
include '../config/db.php';

$id = $_GET['id'];

$equipos = $conexion->query("SELECT * FROM equipos");

$m = $conexion->query("SELECT * FROM mantenimientos WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Mantenimiento</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2 class="mb-4">Editar Mantenimiento</h2>

<form action="actualizar.php" method="POST" class="row g-3">

    <input type="hidden" name="id" value="<?= $m['id'] ?>">

    <div class="col-md-6">
        <label class="form-label">Equipo</label>
        <select name="equipo_id" class="form-select">
            <?php while ($eq = $equipos->fetch_assoc()): ?>
            <option value="<?= $eq['id'] ?>" <?= $eq['id']==$m['equipo_id']?'selected':'' ?>>
                <?= $eq['nombre_equipo'] ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select">
            <option value="preventivo" <?= $m['tipo']=='preventivo'?'selected':'' ?>>Preventivo</option>
            <option value="correctivo" <?= $m['tipo']=='correctivo'?'selected':'' ?>>Correctivo</option>
        </select>
    </div>

    <div class="col-md-12">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control"><?= $m['descripcion'] ?></textarea>
    </div>

    <div class="col-md-4">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" value="<?= $m['fecha'] ?>" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">Técnico</label>
        <input type="text" name="tecnico" value="<?= $m['tecnico'] ?>" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">Costo</label>
        <input type="number" step="0.01" name="costo" value="<?= $m['costo'] ?>" class="form-control">
    </div>

    <div class="col-md-12">
        <label class="form-label">Recomendaciones</label>
        <textarea name="recomendaciones" class="form-control"><?= $m['recomendaciones'] ?></textarea>
    </div>

    <div class="col-12">
        <button class="btn btn-warning">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>

</form>

</body>
</html>
