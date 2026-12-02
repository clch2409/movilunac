<header class="navbar">
    <div class="contenedor navbar-contenido">
        <a href="<?= BASE_URL ?>index.php?area=cliente&c=inicio&a=index" class="navbar-marca">
            MovilUnac <span class="navbar-rol">Cliente</span>
        </a>
        <nav class="navbar-menu">
            <a href="<?= BASE_URL ?>/index.php?area=cliente&c=inicio&a=index" class="navbar-enlace">Inicio</a>
            <a href="<?= BASE_URL ?>/index.php?area=cliente&c=MiViaje&a=index" class="navbar-enlace">Mis Viajes</a>
        </nav>
        <div class="navbar-usuario">
            <span class="navbar-nombre"><?= htmlspecialchars($_SESSION['nombre'] ?? 'Cliente') ?></span>
            <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="navbar-salir">Salir</a>
        </div>
    </div>
</header>
