<?php 
include '../config/db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM equipos WHERE id=$id";
$data = $conexion->query($sql)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Equipo</title>

    <style>
        body { font-family: Arial; background:#f4f6f9; }
        form {
            width: 500px; background:white; padding:20px;
            margin:30px auto; border-radius:10px;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
        }
        input, select {
            width:100%; padding:8px; margin-bottom:10px;
        }
        button {
            background:#1e88e5; color:white; padding:10px 15px;
            border:none; border-radius:5px; cursor:pointer;
        }
    </style>

</head>
<body>

<h2 style="text-align:center;">Editar Equipo</h2>

<form action="actualizar.php" method="POST">

    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <input type="text" name="nombre_equipo" value="<?= $data['nombre_equipo'] ?>" required>
    <input type="text" name="tipo" value="<?= $data['tipo'] ?>" required>
    <input type="text" name="marca" value="<?= $data['marca'] ?>" required>
    <input type="text" name="modelo" value="<?= $data['modelo'] ?>" required>
    <input type="text" name="serie" value="<?= $data['serie'] ?>" required>
    <input type="text" name="ubicacion" value="<?= $data['ubicacion'] ?>" required>

    <select name="estado" required>
        <option <?= $data['estado']=="Operativo"?"selected":"" ?>>Operativo</option>
        <option <?= $data['estado']=="En mantenimiento"?"selected":"" ?>>En mantenimiento</option>
        <option <?= $data['estado']=="Dañado"?"selected":"" ?>>Dañado</option>
    </select>

    <button type="submit">Actualizar</button>

</form>

</body>
</html>
