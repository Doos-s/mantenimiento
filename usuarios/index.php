<?php
include "../auth/seguridad_admin.php";
/*include "../config/db.php";*/

$result = $conexion->query("SELECT * FROM usuarios");
$page = "usuarios"; 
$root_path = "../";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<title>Usuarios</title>
<link rel="stylesheet" href="../css/styles.css">
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <h2>Gestión de Usuarios</h2>

    <a href="crear.php" class="btn btn-primary mb-3">➕ Crear Usuario</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php while($u = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= $u['nombre'] ?></td>
                    <td><?= $u['usuario'] ?></td>
                    <td><?= $u['rol'] ?></td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="editar.php?id=<?= $u['id'] ?>">Editar</a>
                        <a class="btn btn-danger btn-sm" onclick="return confirm('Eliminar usuario?')" href="eliminar.php?id=<?= $u['id'] ?>">Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
