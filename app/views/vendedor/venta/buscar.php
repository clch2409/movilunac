<div class="encabezado-pagina">
    <div>
        <h1>Buscar Viajes Disponibles</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Filtre por origen, destino y fecha para iniciar la venta de boletos</p>
    </div>
    <a href="index.php?area=vendedor&c=venta&a=historial" class="btn btn-borde">Mis Ventas Realizadas</a>
</div>

<form action="index.php" method="GET" class="form-filtros">
    <input type="hidden" name="area" value="vendedor">
    <input type="hidden" name="c" value="venta">
    <input type="hidden" name="a" value="filtrar">

    <div class="form-grupo">
        <label for="origen" class="form-etiqueta">Sede de Origen</label>
        <select id="origen" name="origen" class="form-control"><?php $campo = 'origen'; ?>
            <?php foreach($sedes as $sede): ?>
                <option value="<?= (int)$sede['idSede'] ?>" <?= (($_GET[$campo] ?? '') == $sede['idSede']) ? 'selected' : '' ?>><?= htmlspecialchars($sede['nombre']) . ' - ' . htmlspecialchars($sede['ciudad']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-grupo">
        <label for="destino" class="form-etiqueta">Sede de Destino</label>
        <select id="destino" name="destino" class="form-control"><?php $campo = 'destino'; ?>
            <?php foreach($sedes as $sede): ?>
                <option value="<?= (int)$sede['idSede'] ?>" <?= (($_GET[$campo] ?? '') == $sede['idSede']) ? 'selected' : '' ?>><?= htmlspecialchars($sede['nombre']) . ' - ' . htmlspecialchars($sede['ciudad']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-grupo">
        <label for="fecha" class="form-etiqueta">Fecha de Salida</label>
        <input
            type="date"
            id="fecha"
            name="fecha"
            class="form-control"
            value="<?= htmlspecialchars($_GET['fecha'] ?? '') ?>"
        >
    </div>

    <div style="display: flex; gap: var(--espacio-xs);">
        <button type="submit" class="btn btn-primario">Buscar Viajes</button>
        <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-borde">Limpiar</a>
    </div>
</form>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>Ruta (Origen &rarr; Destino)</th>
                <th>Salida</th>
                <th>Llegada Est.</th>
                <th>Bus / Servicio</th>
                <th>Capacidad</th>
                <th>Asientos Ocupados</th>
                <th>Asientos Libres</th>
                <th>Precio</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($viajes)): ?>
              <?php foreach($viajes as $viaje): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($viaje['sedeOrigen']) ?></strong> (<?= htmlspecialchars($viaje['ciudadOrigen']) ?>) &rarr; <strong><?= htmlspecialchars($viaje['sedeDestino']) ?></strong> (<?= htmlspecialchars($viaje['ciudadDestino']) ?>)
                    </td>
                    <td><?= date("d/m/Y h:i A", strtotime($viaje['fechaSalida'])) ?></td>
                    <td><?= date("d/m/Y h:i A", strtotime($viaje['fechaLlegadaEstimada'])) ?></td>
                    <td>
                        <strong><?= htmlspecialchars($viaje['placaBus']) ?></strong> <span class="badge badge-info"><?= htmlspecialchars($viaje['tipoBus']) ?></span>
                    </td>
                    <td>
                        <span class="badge badge-advertencia"><?= htmlspecialchars((string)$viaje['capacidad']) ?></span>
                    </td>
                    <td>
                        <span class="badge badge-error"><?= htmlspecialchars((string)$viaje['asientosOcupados']) ?> ocupados</span>
                    </td>
                    <td>
                        <span class="badge badge-exito"><?= htmlspecialchars((string)$viaje['asientosDisponibles']) ?> libres</span>
                    </td>
                    <td><strong>S/ <?= number_format((float)$viaje['precio'], 2) ?></strong></td>
                    <td>
                        <div class="tabla-acciones">
                            <a href="index.php?area=vendedor&c=venta&a=cliente&id=<?= $viaje['idViaje'] ?>" class="btn btn-primario btn-sm">
                                <span class="material-symbols-outlined">sell</span> Vender
                            </a>
                        </div>
                    </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9" class="estado-vacio">
                    <h3>No hay viajes</h3>
                    <p class="texto-suave">No se encontraron salidas programadas con los filtros seleccionados.</p>
                    <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-borde">Ver todos los viajes próximos</a>
                </td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>