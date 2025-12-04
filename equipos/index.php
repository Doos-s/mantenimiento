<?php 
include '../config/db.php';

$sql = "SELECT * FROM equipos ORDER BY id DESC";
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Equipos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #E8EDF2;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: white;
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo-container {
            text-align: center;
            padding: 0 20px 30px;
            border-bottom: 1px solid #E8EDF2;
            margin-bottom: 20px;
        }

        .logo-container img {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
            object-fit: contain;
        }

        .logo-container h3 {
            font-size: 16px;
            color: #023047;
            font-weight: 600;
        }

        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #6B7280;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            border-left: 3px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            background: #F0F4FF;
            color: #209EBB;
            border-left-color: #209EBB;
        }

        .menu-item .icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-item .icon svg {
            width: 20px;
            height: 20px;
            transition: all 0.3s;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        /* HEADER */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #023047;
            font-weight: 600;
        }

        .breadcrumb {
            font-size: 14px;
            color: #6B7280;
            margin-top: 5px;
        }

        .breadcrumb a {
            color: #209EBB;
            text-decoration: none;
        }

        .btn-primary {
            background: #209EBB;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1E88E5;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 158, 187, 0.3);
        }

        /* STATS CARDS */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-mini-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-mini-card .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-mini-card.blue .icon-box { background: #E3F2FD; color: #209EBB; }
        .stat-mini-card.orange .icon-box { background: #FFF4E6; color: #FC8500; }
        .stat-mini-card.yellow .icon-box { background: #FFF9E6; color: #FFB701; }
        .stat-mini-card.green .icon-box { background: #E8F5E9; color: #4CAF50; }

        .stat-mini-card .info h4 {
            font-size: 12px;
            color: #6B7280;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .stat-mini-card .info .number {
            font-size: 24px;
            font-weight: bold;
            color: #023047;
        }

        /* TABLE */
        .table-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h2 {
            font-size: 18px;
            color: #023047;
            font-weight: 600;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 8px 35px 8px 15px;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            font-size: 14px;
            width: 250px;
        }

        .search-box::after {
            content: "🔍";
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            border-bottom: 2px solid #E8EDF2;
        }

        th {
            padding: 15px 10px;
            text-align: left;
            font-size: 12px;
            color: #6B7280;
            font-weight: 600;
            text-transform: uppercase;
        }

        td {
            padding: 15px 10px;
            border-bottom: 1px solid #F3F4F6;
            color: #374151;
            font-size: 14px;
        }

        tbody tr {
            transition: all 0.2s;
        }

        tbody tr:hover {
            background: #F9FAFB;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-badge.operativo { background: #E8F5E9; color: #4CAF50; }
        .status-badge.mantenimiento { background: #FFF4E6; color: #FC8500; }
        .status-badge.inactivo { background: #FFE5E5; color: #FF4444; }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-edit {
            background: #E3F2FD;
            color: #209EBB;
        }

        .btn-edit:hover {
            background: #209EBB;
            color: white;
        }

        .btn-delete {
            background: #FFE5E5;
            color: #FF4444;
        }

        .btn-delete:hover {
            background: #FF4444;
            color: white;
        }

        .equipment-name {
            font-weight: 600;
            color: #023047;
        }

        .equipment-type {
            font-size: 12px;
            color: #6B7280;
            display: block;
            margin-top: 3px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #9CA3AF;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo-container">
        <img src="../img/logo-man.png" alt="Logo Sistema de Mantenimiento">
        <h3>Sistema de Control de Mantenimiento</h3>
    </div>

    <a href="../index.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
            </svg>
        </span>
        <span>Dashboard</span>
    </a>

    <a href="index.php" class="menu-item active">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z"/>
            </svg>
        </span>
        <span>Equipos</span>
    </a>

    <a href="../mantenimientos/index.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/>
            </svg>
        </span>
        <span>Mantenimientos</span>
    </a>

    <a href="../usuarios/index.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
            </svg>
        </span>
        <span>Usuarios</span>
    </a>

    <a href="../reportes/index.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
            </svg>
        </span>
        <span>Reportes</span>
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1>Gestión de Equipos</h1>
            <div class="breadcrumb">
                <a href="../index.php">Dashboard</a> / Equipos
            </div>
        </div>
        <a href="crear.php" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
            </svg>
            Registrar Equipo
        </a>
    </div>

    <!-- STATS -->
    <?php 
    $total = $result->num_rows;
    $operativos = $conexion->query("SELECT COUNT(*) as total FROM equipos WHERE estado='Operativo'")->fetch_assoc()['total'];
    $mantenimiento = $conexion->query("SELECT COUNT(*) as total FROM equipos WHERE estado='Mantenimiento'")->fetch_assoc()['total'];
    $inactivos = $conexion->query("SELECT COUNT(*) as total FROM equipos WHERE estado='Inactivo'")->fetch_assoc()['total'];
    ?>

    <div class="stats-container">
        <div class="stat-mini-card blue">
            <div class="icon-box">📊</div>
            <div class="info">
                <h4>Total Equipos</h4>
                <div class="number"><?= $total ?></div>
            </div>
        </div>

        <div class="stat-mini-card green">
            <div class="icon-box">✅</div>
            <div class="info">
                <h4>Operativos</h4>
                <div class="number"><?= $operativos ?></div>
            </div>
        </div>

        <div class="stat-mini-card orange">
            <div class="icon-box">🔧</div>
            <div class="info">
                <h4>En Mantenimiento</h4>
                <div class="number"><?= $mantenimiento ?></div>
            </div>
        </div>

        <div class="stat-mini-card yellow">
            <div class="icon-box">⚠️</div>
            <div class="info">
                <h4>Inactivos</h4>
                <div class="number"><?= $inactivos ?></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container">
        <div class="table-header">
            <h2>Lista de Equipos Registrados</h2>
            <div class="search-box">
                <input type="text" placeholder="Buscar equipos..." id="searchInput">
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Equipo</th>
                    <th>Marca / Modelo</th>
                    <th>Nº Serie</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $result->data_seek(0); // Reset pointer
                if ($result->num_rows > 0):
                    while($row = $result->fetch_assoc()): 
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td>
                            <span class="equipment-name"><?= htmlspecialchars($row['nombre_equipo']) ?></span>
                            <span class="equipment-type"><?= htmlspecialchars($row['tipo']) ?></span>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($row['marca']) ?></strong><br>
                            <span style="color: #6B7280; font-size: 12px;"><?= htmlspecialchars($row['modelo']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['serie']) ?></td>
                        <td><?= htmlspecialchars($row['ubicacion']) ?></td>
                        <td>
                            <span class="status-badge <?= strtolower($row['estado']) ?>">
                                <?= htmlspecialchars($row['estado']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-action btn-edit">
                                    ✏️ Editar
                                </a>
                                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-action btn-delete"
                                   onclick="return confirm('¿Seguro de eliminar este equipo?')">
                                    🗑️ Eliminar
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php 
                    endwhile;
                else: 
                ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"/>
                                </svg>
                                <p>No hay equipos registrados aún</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toUpperCase();
    let table = document.querySelector('table tbody');
    let tr = table.getElementsByTagName('tr');

    for (let i = 0; i < tr.length; i++) {
        let td = tr[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < td.length; j++) {
            if (td[j]) {
                let txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        tr[i].style.display = found ? "" : "none";
    }
});
</script>

</body>
</html>