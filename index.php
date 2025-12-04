<?php
session_start();


include 'config/db.php';
include "auth/seguridad.php";

// Variables para el sidebar
$page = 'dashboard';
$root_path = '';

// CONSULTA DE MANTENIMIENTOS PENDIENTES (fecha >= hoy)
$hoy = date("Y-m-d");

$sql = "SELECT m.*, 
               e.nombre_equipo AS equipo_nombre,
               e.marca AS equipo_marca,
               e.modelo AS equipo_modelo
        FROM mantenimientos m
        LEFT JOIN equipos e ON m.equipo_id = e.id
        WHERE m.fecha >= '$hoy'
        ORDER BY m.fecha ASC";

$result = $conexion->query($sql);

// Obtener contadores para las tarjetas
$total_equipos = $conexion->query("SELECT COUNT(*) as total FROM equipos")->fetch_assoc()['total'];
$total_mantenimientos = $conexion->query("SELECT COUNT(*) as total FROM mantenimientos")->fetch_assoc()['total'];
$total_pendientes = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Mantenimiento</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="page-layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo-container">
        <img src="img/logo-man.png" alt="Logo Sistema de Mantenimiento">
        <h3>Sistema de Control de Mantenimiento</h3>
    </div>

    <a href="index.php" class="menu-item active">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="20" height="20">
                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
            </svg>
        </span>
        <span>Dashboard</span>
    </a>

    <a href="equipos/index.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="20" height="20">
                <path d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4C2.9 4 2 4.9 2 6v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z"/>
            </svg>
        </span>
        <span>Equipos</span>
    </a>

    <a href="mantenimientos/index.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="20" height="20">
                <path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/>
            </svg>
        </span>
        <span>Mantenimientos</span>
    </a>

    <?php if ($_SESSION['rol'] === 'ADMIN'): ?>
    <a href="usuarios/index.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="20" height="20">
                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
            </svg>
        </span>
        <span>Usuarios</span>
    </a>
    <?php endif; ?>

    <a href="#" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="20" height="20">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
            </svg>
        </span>
        <span>Reportes</span>
    </a>

    <a href="#" class="menu-item" style="margin-top: auto;">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="20" height="20">
                <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
            </svg>
        </span>
        <span>Configuración</span>
    </a>

    <a href="auth/login.php" class="menu-item">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="20" height="20">
                <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
            </svg>
        </span>
        <span>Cerrar Sesión</span>
    </a>

</div>


<div class="main-content">

    <div class="top-header">
        <div class="search-bar">
            <input type="text" placeholder="Buscar equipos, mantenimientos...">
        </div>

        <div class="header-actions">
            

            <div class="user-info">
                <div class="user-avatar">SA</div>
                <div>
                   <div style="font-weight: 600; font-size: 14px; color: #023047;">
    <?= isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Administrador' ?>
</div>

                    <div style="font-size: 12px; color: #6B7280;">
                        <?= $_SESSION['rol'] ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="welcome-banner">
        <h1>Bienvenido al Sistema</h1>
        <p>Tienes <?= $total_pendientes ?> mantenimientos pendientes. ¡Es hora de comenzar!</p>
        <button class="btn-review" onclick="location.href='mantenimientos/index.php'">Revisar</button>
    </div>

    <div class="section-header">
        <h2>Resumen General</h2>
    </div>

    <div class="cards-grid">

        <div class="stat-card blue" onclick="location.href='equipos/index.php'">
            <h3>Total Equipos</h3>
            <div class="number"><?= $total_equipos ?></div>
        </div>

        <div class="stat-card orange" onclick="location.href='mantenimientos/index.php'">
            <h3>Mantenimientos</h3>
            <div class="number"><?= $total_mantenimientos ?></div>
        </div>

        <div class="stat-card yellow">
            <h3>Pendientes</h3>
            <div class="number"><?= $total_pendientes ?></div>
        </div>

        <div class="stat-card dark" onclick="location.href='reportes/index.php'">
            <h3>Reportes</h3>
            <div class="number">Ver</div>
        </div>

    </div>

    <div class="section-header">
        <h2>Mantenimientos Próximos</h2>
        <a href="mantenimientos/index.php" class="view-all">Ver Todos →</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Equipo</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                    <th>Técnico</th>
                    <th>Costo</th>
                </tr>
            </thead>
            <tbody>

            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['equipo_nombre']) ?></td>
                    <td><?= htmlspecialchars($row['tipo']) ?></td>
                    <td><?= htmlspecialchars($row['descripcion']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['fecha'])) ?></td>
                    <td><?= htmlspecialchars($row['tecnico']) ?></td>
                    <td>S/ <?= number_format($row['costo'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No hay mantenimientos pendientes</td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
