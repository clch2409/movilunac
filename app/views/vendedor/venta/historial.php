<div class="encabezado-pagina">
    <div>
        <h1>Mis Ventas</h1>
        <p class="texto-suave">Boletos registrados con tu usuario</p>
    </div>
    <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-primario">Nueva venta</a>
</div>

<form action="index.php" method="GET" class="form-filtros">
    <input type="hidden" name="area" value="vendedor">
    <input type="hidden" name="c" value="venta">
    <input type="hidden" name="a" value="historial">
    <div class="form-grupo">
        <label for="desde" class="form-etiqueta">Desde</label>
        <input type="date" id="desde" name="desde" class="form-control" value="<?= htmlspecialchars($desde) ?>">
    </div>
    <div class="form-grupo">
        <label for="hasta" class="form-etiqueta">Hasta</label>
        <input type="date" id="hasta" name="hasta" class="form-control" value="<?= htmlspecialchars($hasta) ?>">
    </div>
    <div class="tabla-acciones">
        <button type="submit" class="btn btn-primario">Filtrar</button>
        <a href="index.php?area=vendedor&c=venta&a=historial" class="btn btn-borde">Limpiar</a>
    </div>
</form>

<?php if (empty($ventas)): ?>
    <div class="tarjeta"><div class="tarjeta-cuerpo estado-vacio"><h3>Sin ventas</h3><p class="texto-suave">No hay ventas para el filtro elegido.</p></div></div>
<?php else: ?>
<div class="tabla-contenedor">
    <table class="tabla">
        <thead><tr><th>Código</th><th>Fecha venta</th><th>Pasajero</th><th>Ruta</th><th>Salida</th><th>Asiento</th><th>Pago</th><th>Monto</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($ventas as $v): ?>
            <tr>
                <td><strong><?= htmlspecialchars($v['codigo']) ?></strong></td>
                <td><?= date('d/m/Y h:i A', strtotime($v['fechaVenta'])) ?></td>
                <td><?= htmlspecialchars($v['nombres'] . ' ' . $v['apPaterno']) ?><br><small><?= htmlspecialchars($v['dni']) ?></small></td>
                <td><?= htmlspecialchars($v['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($v['ciudadDestino']) ?></td>
                <td><?= date('d/m/Y h:i A', strtotime($v['fechaSalida'])) ?></td>
                <td>#<?= (int)$v['numeroAsiento'] ?></td>
                <td><?= htmlspecialchars(ucfirst($v['metodo'] ?? '—')) ?></td>
                <td>S/ <?= number_format((float)$v['precio'], 2) ?></td>
                <td><span class="badge badge-<?= $v['estado'] === 'vendido' ? 'exito' : 'error' ?>"><?= htmlspecialchars($v['estado']) ?></span></td>
                <td><a class="btn btn-borde btn-sm" href="index.php?area=vendedor&c=venta&a=comprobante&id=<?= (int)$v['idBoleto'] ?>">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
