<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Equipo</title>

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

<h2 style="text-align:center;">Registrar Nuevo Equipo</h2>

<form action="guardar.php" method="POST">

    <input type="text" name="nombre_equipo" placeholder="Nombre del equipo" required>
    <input type="text" name="tipo" placeholder="Tipo" required>
    <input type="text" name="marca" placeholder="Marca" required>
    <input type="text" name="modelo" placeholder="Modelo" required>
    <input type="text" name="serie" placeholder="Número de serie" required>
    <input type="text" name="ubicacion" placeholder="Ubicación" required>

    <select name="estado" required>
        <option value="Operativo">Operativo</option>
        <option value="En mantenimiento">En mantenimiento</option>
        <option value="Dañado">Dañado</option>
    </select>

    <button type="submit">Guardar</button>

</form>

</body>
</html>
