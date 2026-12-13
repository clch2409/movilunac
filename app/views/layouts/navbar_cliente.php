<header class="navbar">
    <div class="contenedor navbar-contenido">
        <a href="<?= BASE_URL ?>/index.php?area=cliente&c=inicio&a=index" class="navbar-marca">
            <img class="navbar-logo-texto" src="<?= BASE_URL ?>/img/logo_texto.png" alt="MovilUnac"> <span class="navbar-rol">Cliente</span>
        </a>
        <button type="button" class="navbar-toggle" id="navbar-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="navbar-colapsable">
            <span></span><span></span><span></span>
        </button>
        <div class="navbar-colapsable" id="navbar-colapsable">
            <nav class="navbar-menu">
            <a href="<?= BASE_URL ?>/index.php?area=cliente&c=inicio&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'inicio' ? ' activo' : '' ?>">Inicio</a>
            <a href="<?= BASE_URL ?>/index.php?area=cliente&c=viaje&a=index" class="navbar-enlace<?= ($_GET['c'] ?? '') === 'viaje' ? ' activo' : '' ?>">Mis viajes</a>
            </nav>
            <div class="navbar-usuario">
                <span class="navbar-nombre"><?= htmlspecialchars($_SESSION['nombre'] ?? 'Cliente') ?></span>
                <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="navbar-salir">Salir</a>
            </div>
        </div>
    </div>
</header>
