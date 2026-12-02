<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' - MovilUnac' : 'MovilUnac' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/style/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/style/layout.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/style/components.css">
    <?php if (!empty($estilosExtra) && is_array($estilosExtra)): ?>
        <?php foreach ($estilosExtra as $css): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>/style/<?= htmlspecialchars($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if (!empty($usarLeaflet)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <?php endif; ?>
</head>
<body>
<div class="app-wrapper">
    <?php if (isset($_SESSION['idUsuario'], $_SESSION['idrol'])): ?>
        <?php
            $rolActual = match($_SESSION['idrol']) {
                ROL_ADMIN_ID => 'admin',
                ROL_VENDEDOR_ID => 'vendedor',
                ROL_CLIENTE_ID => 'cliente',
                default => null,

            };
            $archivoNavbar = __DIR__ . '/navbar_' . $rolActual . '.php';
            if (file_exists($archivoNavbar)) {
                require $archivoNavbar;
            }
        ?>
    <?php endif; ?>
