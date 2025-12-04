<?php
include "../seguridad_admin.php";
$page = "usuarios";
$root_path = "../";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<title>Crear Usuario</title>
<link rel="stylesheet" href="../css/styles.css">
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<h2>Crear Usuario</h2>

<form action="guardar.php" method="POST" class="form">

    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Usuario:</label>
    <input type="text" name="usuario" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <label>Rol:</label>
    <select name="rol" required>
        <option value="admin">Administrador</option>
        <option value="usuario">Usuario</option>
    </select>

    <button class="btn btn-primary">Guardar</button>
</form>

</div>

</body>
</html>
