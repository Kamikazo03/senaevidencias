<aside class="sidebar" id="sidebar">

    <h2 class="logo">CONFIPYM</h2>
    <img class="imagen" src="assets/img/logo.png?v=<?= filemtime('assets/img/logo.png'); ?>">
    <button class="toggle-btn" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>

    <nav class="menu">
        <a href="index.php" class="<?= ($paginaActual == 'dashboard') ? 'active' : ''; ?>"><span>📊</span><span class="text">Dashboard</span></a>
        <a href="sinpagina.php" class="<?= ($paginaActual == 'inventario') ? 'active' : ''; ?>"><span>📦</span><span class="text">Inventario</span></a>
        <a href="productos.php" class="<?= ($paginaActual == 'productos') ? 'active' : ''; ?>"><span>🧁</span><span class="text">Productos</span></a>
        <a href="sinpagina.php" class="<?= ($paginaActual == 'ventas') ? 'active' : ''; ?>"><span>🛒</span><span class="text">Ventas</span></a>
        <a href="sinpagina.php" class="<?= ($paginaActual == 'ingresos') ? 'active' : ''; ?>"><span>💰</span><span class="text">Ingresos</span></a>
        <a href="sinpagina.php" class="<?= ($paginaActual == 'gastos') ? 'active' : ''; ?>"><span>🧾</span><span class="text">Gastos</span></a>
        <a href="sinpagina.php" class="<?= ($paginaActual == 'reportes') ? 'active' : ''; ?>"><span>📈</span><span class="text">Reportes</span></a>
        <a href="#" class="<?= ($paginaActual == 'configuracion') ? 'active' : ''; ?>"><span>⚙️</span><span class="text">Configuración</span></a>
    </nav>
</aside>

<!-- Perfil del usuario (próximamente) -->