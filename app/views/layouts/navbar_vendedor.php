<header class="navbar">
    <div class="contenedor navbar-contenido">
        <a href="<?= BASE_URL ?>/index.php?area=vendedor&c=inicio&a=index" class="navbar-marca">
            MovilUnac <span class="navbar-rol">Vendedor</span>
        </a>
        <nav class="navbar-menu">
            <a href="<?= BASE_URL ?>/index.php?area=vendedor&c=inicio&a=index" class="navbar-enlace">Inicio</a>
            <a href="<?= BASE_URL ?>/index.php?area=vendedor&c=venta&a=buscar" class="navbar-enlace">Vender Boleto</a>
            <a href="<?= BASE_URL ?>/index.php?area=vendedor&c=venta&a=historial" class="navbar-enlace">Mis Ventas</a>
        </nav>
        <div class="navbar-usuario">
            <span class="navbar-nombre"><?= htmlspecialchars($_SESSION['nombre'] ?? 'Vendedor') ?></span>
            <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="navbar-salir">Salir</a>
        </div>
    </div>
</header>
