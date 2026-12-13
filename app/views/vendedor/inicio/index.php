<div class="encabezado-pagina">
    <div>
        <h1>Panel del Vendedor</h1>
        <p class="texto-suave">Resumen de tus ventas y próximas salidas</p>
    </div>
    <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-primario">Vender boleto</a>
</div>

<div class="grilla-kpi mb-lg">
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Boletos hoy</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['boletosHoy'] ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Monto hoy</span><span class="tarjeta-kpi-valor">S/ <?= number_format((float)$resumen['montoHoy'], 2) ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Boletos totales</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['boletosTotal'] ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Monto total</span><span class="tarjeta-kpi-valor">S/ <?= number_format((float)$resumen['montoTotal'], 2) ?></span></div>
</div>

<h2 class="titulo-seccion">Próximas salidas</h2>
<div class="tabla-contenedor mb-lg">
    <table class="tabla">
        <thead><tr><th>Ruta</th><th>Salida</th><th>Bus</th><th>Libres</th><th>Precio</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($proximos as $v): ?>
            <tr>
                <td><?= htmlspecialchars($v['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($v['ciudadDestino']) ?></td>
                <td><?= date('d/m/Y h:i A', strtotime($v['fechaSalida'])) ?></td>
                <td><?= htmlspecialchars($v['placaBus']) ?></td>
                <td><span class="badge badge-exito"><?= (int)$v['asientosDisponibles'] ?></span></td>
                <td>S/ <?= number_format((float)$v['precio'], 2) ?></td>
                <td><a class="btn btn-primario btn-sm" href="index.php?area=vendedor&c=venta&a=cliente&id=<?= (int)$v['idViaje'] ?>">Vender</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($proximos)): ?><tr><td colspan="6" class="estado-vacio">No hay salidas programadas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<h2 class="titulo-seccion">Mis últimas ventas</h2>
<div class="tabla-contenedor">
    <table class="tabla">
        <thead><tr><th>Código</th><th>Pasajero</th><th>Ruta</th><th>Monto</th><th>Estado</th></tr></thead>
        <tbody>
        <?php foreach ($ultimas as $u): ?>
            <tr>
                <td><a href="index.php?area=vendedor&c=venta&a=comprobante&id=<?= (int)$u['idBoleto'] ?>"><?= htmlspecialchars($u['codigo']) ?></a></td>
                <td><?= htmlspecialchars($u['nombres'] . ' ' . $u['apPaterno']) ?></td>
                <td><?= htmlspecialchars($u['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($u['ciudadDestino']) ?></td>
                <td>S/ <?= number_format((float)$u['precio'], 2) ?></td>
                <td><span class="badge badge-<?= $u['estado'] === 'vendido' ? 'exito' : 'error' ?>"><?= htmlspecialchars($u['estado']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($ultimas)): ?><tr><td colspan="5" class="estado-vacio">Aún no registras ventas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
