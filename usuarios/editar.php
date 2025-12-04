<?php
include "../seguridad_admin.php";
include "../config/db.php";

$id = $_GET['id'];
$u = $conexion->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();

$page = "usuarios";
$root_path = "../";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<title>Editar Usuario</title>
<link rel="stylesheet" href="../css/styles.css">
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<h2>Editar Usuario</h2>

<form action="actualizar.php" method="POST" class="form">

    <input type="hidden" name="id" value="<?= $u['id'] ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= $u['nombre'] ?>" required>

    <label>Usuario:</label>
    <input type="text" name="usuario" value="<?= $u['usuario'] ?>" required>

    <label>Rol:</label>
    <select name="rol">
        <option value="admin" <?= $u['rol']=='admin'?'selected':'' ?>>Administrador</option>
        <option value="usuario" <?= $u['rol']=='usuario'?'selected':'' ?>>Usuario</option>
    </select>

    <label>Nueva contraseña (opcional):</label>
    <input type="password" name="password">

    <button class="btn btn-primary">Actualizar</button>
</form>

</div>

</body>
</html>
