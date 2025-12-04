<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="sidebar">
    <div class="logo-container">
        <img src="<?= isset($root_path) ? $root_path : '' ?>img/logo-man.png" alt="Logo">
        <h3>Sistema de Control de Mantenimiento</h3>
    </div>

    <a href="<?= isset($root_path) ? $root_path : '../' ?>index.php" class="menu-item <?= $page == 'dashboard' ? 'active' : '' ?>">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
            </svg>
        </span>
        <span>Dashboard</span>
    </a>

    <a href="<?= isset($root_path) ? $root_path : '../' ?>equipos/index.php" class="menu-item <?= $page == 'equipos' ? 'active' : '' ?>">
        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z"/>
            </svg>
        </span>
        <span>Equipos</span>
    </a>
<a href="<?= isset($root_path) ? $root_path : '../' ?>usuarios/index.php" class="menu-item <?= $page == 'usuarios' ? 'active' : '' ?>">
    
    <span class="icon">
    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
    <a href="<?= isset($root_path) ? $root_path : '../' ?>usuarios/index.php" 
       class="menu-item <?= $page == 'usuarios' ? 'active' : '' ?>">

        <span class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" 
                 fill="currentColor" width="20" height="20">
                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 
                    0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 
                    2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 
                    3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 
                    0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
            </svg>
        </span>

        <span>Usuarios</span>
    </a>
<?php endif; ?>

</div>