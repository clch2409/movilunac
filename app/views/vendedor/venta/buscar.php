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
        <select id="origen" name="origen" class="form-control">
            <?php foreach($sedes as $sede): ?>
                <option value="<?= $sede['idSede'] ?>"><?= htmlspecialchars($sede['nombre']) . ' - ' . htmlspecialchars($sede['ciudad']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-grupo">
        <label for="destino" class="form-etiqueta">Sede de Destino</label>
        <select id="destino" name="destino" class="form-control">
            <?php foreach($sedes as $sede): ?>
                <option value="<?= $sede['idSede'] ?>"><?= htmlspecialchars($sede['nombre']) . ' - ' . htmlspecialchars($sede['ciudad']) ?></option>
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
                    <td><?= date("d/m/Y h:i A", htmlspecialchars(strtotime($viaje['fechaSalida']))) ?></td>
                    <td><?= date("d/m/Y h:i A", htmlspecialchars(strtotime($viaje['fechaLlegadaEstimada']))) ?></td>
                    <td>
                        <strong><?= $viaje['placaBus'] ?></strong> <span class="badge badge-info"><?= $viaje['tipoBus'] ?></span>
                    </td>
                    <td>
                        <span class="badge badge-advertencia"><?= $viaje['capacidad'] ?></span>
                    </td>
                    <td>
                        <span class="badge badge-error"><?= $viaje['asientosOcupados'] ?> ocupados</span>
                    </td>
                    <td>
                        <span class="badge badge-exito"><?= $viaje['asientosDisponibles'] ?> libres</span>
                    </td>
                    <td><strong>S/ <?= $viaje['precio'] ?></strong></td>
                    <td>
                        <div class="tabla-acciones">
                            <a href="index.php?area=vendedor&c=venta&a=asientos&id=<?= $viaje['idViaje'] ?>" class="btn btn-primario btn-sm">
                                <span class="material-symbols-outlined">seat_window</span>
                            </a>
                        </div>
                    </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <div class="tarjeta">
                      <div class="tarjeta-cuerpo" style="text-align: center; padding: var(--espacio-xl);">
                          <h3 style="margin-bottom: var(--espacio-xs);">No hay viajes</h3>
                          <p style="color: var(--color-texto-suave); margin-bottom: var(--espacio-md);">No se encontraron salidas programadas con los filtros seleccionados.</p>
                          <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-borde">Ver todos los viajes próximos</a>
                      </div>
                  </div>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>