<header class="navbar">
    <div class="contenedor navbar-contenido">
        <a href="<?= BASE_URL ?>/index.php?area=admin&c=dashboard&a=index" class="navbar-marca">
            <img class="navbar-logo-texto" src="<?= BASE_URL ?>/img/logo_texto.png" alt="MovilUnac"> <span class="navbar-rol">Admin</span>
        </a>
        <button type="button" class="navbar-toggle" id="navbar-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="navbar-colapsable">
            <span></span><span></span><span></span>
        </button>
        <div class="navbar-colapsable" id="navbar-colapsable">
            <nav class="navbar-menu">
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=dashboard&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'dashboard' ? ' activo' : '' ?>">Dashboard</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=sede&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'sede' ? ' activo' : '' ?>">Sedes</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=usuario&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'usuario' ? ' activo' : '' ?>">Usuarios</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=ruta&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'ruta' ? ' activo' : '' ?>">Rutas</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=bus&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'bus' ? ' activo' : '' ?>">Buses</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=viaje&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'viaje' ? ' activo' : '' ?>">Viajes</a>
            <a href="<?= BASE_URL ?>/index.php?area=admin&c=boleto&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'boleto' ? ' activo' : '' ?>">Boletos</a>
            </nav>
            <div class="navbar-usuario">
                <span class="navbar-nombre"><?= htmlspecialchars($_SESSION['nombre'] ?? 'Admin') ?></span>
                <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="navbar-salir">Salir</a>
            </div>
        </div>
    </div>
</header>
