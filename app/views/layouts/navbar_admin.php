<header class="navbar">
    <div class="contenedor navbar-contenido">
        <a href="<?= BASE_URL ?>/index.php?area=admin&c=dashboard&a=index" class="navbar-marca">
            <img class="navbar-logo-texto" src="<?= BASE_URL ?>/img/logo_texto.png" alt="Logo en Texto"> <span class="navbar-rol">Admin</span>
        </a>
        <nav class="navbar-menu">
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=dashboard&a=index" class="navbar-enlace">Dashboard</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=sede&a=index" class="navbar-enlace">Sedes</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=usuario&a=index" class="navbar-enlace">Usuarios</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=ruta&a=index" class="navbar-enlace">Rutas</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=bus&a=index" class="navbar-enlace">Buses</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=viaje&a=index" class="navbar-enlace">Viajes</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=boleto&a=index" class="navbar-enlace">Boletos</a>
        </nav>
        <div class="navbar-usuario">
            <span class="navbar-nombre"><?= htmlspecialchars($_SESSION['nombre'] ?? 'Administrador') ?></span>
            <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="navbar-salir">Salir</a>
        </div>
    </div>
</header>
