<div class="encabezado-pagina">
    <div>
        <h1>Boletos y Pagos</h1>
        <p class="texto-suave">Consulta, filtra y anula ventas (máx. 300 resultados)</p>
    </div>
</div>

<form action="index.php" method="GET" class="form-filtros">
    <input type="hidden" name="area" value="admin">
    <input type="hidden" name="c" value="boleto">
    <input type="hidden" name="a" value="index">
    <div class="form-grupo">
        <label for="q" class="form-etiqueta">Código, DNI o nombre</label>
        <input type="text" id="q" name="q" class="form-control" value="<?= htmlspecialchars($filtros['q']) ?>">
    </div>
    <div class="form-grupo">
        <label for="estado" class="form-etiqueta">Estado</label>
        <select id="estado" name="estado" class="form-control">
            <option value="">Todos</option>
            <?php foreach (['vendido', 'anulado'] as $e): ?>
                <option value="<?= $e ?>" <?= $filtros['estado'] === $e ? 'selected' : '' ?>><?= ucfirst($e) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-grupo">
        <label for="desde" class="form-etiqueta">Vendido desde</label>
        <input type="date" id="desde" name="desde" class="form-control" value="<?= htmlspecialchars($filtros['desde']) ?>">
    </div>
    <div class="form-grupo">
        <label for="hasta" class="form-etiqueta">Hasta</label>
        <input type="date" id="hasta" name="hasta" class="form-control" value="<?= htmlspecialchars($filtros['hasta']) ?>">
    </div>
    <div class="tabla-acciones">
        <button type="submit" class="btn btn-primario">Filtrar</button>
        <a href="index.php?area=admin&c=boleto&a=index" class="btn btn-borde">Limpiar</a>
    </div>
</form>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead><tr><th>Código</th><th>Venta</th><th>Pasajero</th><th>Ruta</th><th>Salida</th><th>Vendedor</th><th>Pago</th><th>Monto</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($boletos as $b): ?>
            <tr>
                <td><strong><?= htmlspecialchars($b['codigo']) ?></strong></td>
                <td><?= date('d/m/Y h:i A', strtotime($b['fechaVenta'])) ?></td>
                <td><?= htmlspecialchars($b['nombres'] . ' ' . $b['apPaterno']) ?><br><small><?= htmlspecialchars($b['dni']) ?></small></td>
                <td><?= htmlspecialchars($b['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($b['ciudadDestino']) ?></td>
                <td><?= date('d/m/Y h:i A', strtotime($b['fechaSalida'])) ?></td>
                <td><?= htmlspecialchars($b['vendedor'] . ' ' . $b['vendedorAp']) ?></td>
                <td><?= htmlspecialchars(ucfirst($b['metodo'] ?? '—')) ?> <small>(<?= htmlspecialchars($b['estadoPago'] ?? '—') ?>)</small></td>
                <td>S/ <?= number_format((float)$b['precio'], 2) ?></td>
                <td><span class="badge badge-<?= $b['estado'] === 'vendido' ? 'exito' : 'error' ?>"><?= htmlspecialchars($b['estado']) ?></span></td>
                <td><a class="btn btn-borde btn-sm" href="index.php?area=admin&c=boleto&a=detalle&id=<?= (int)$b['idBoleto'] ?>">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($boletos)): ?><tr><td colspan="10" class="estado-vacio">No se encontraron boletos.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
