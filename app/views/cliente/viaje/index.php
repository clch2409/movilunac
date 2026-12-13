<div class="encabezado-pagina">
    <div>
        <h1>Mis Viajes</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Consulta tu próximo viaje programado y el historial de tus traslados realizados</p>
    </div>
</div>

<?php if (!empty($viajeProximo)): ?>
<div class="tarjeta" style="border-top: 3px solid var(--color-primario);">
    <div class="tarjeta-cabecera">
        <div>
            <span class="badge badge-info" style="margin-bottom: 4px;">Próximo Viaje</span>
            <h3><?= htmlspecialchars($viajeProximo['ciudadOrigen']) ?> (<?= htmlspecialchars($viajeProximo['sedeOrigen']) ?>) &rarr; <?= htmlspecialchars($viajeProximo['ciudadDestino']) ?> (<?= htmlspecialchars($viajeProximo['sedeDestino']) ?>)</h3>
        </div>
        <a href="index.php?area=cliente&c=viaje&a=detalle&id=<?= (int)$viajeProximo['idBoleto'] ?>" class="btn btn-primario btn-sm">Ver Detalle y Mapa</a>
    </div>
    <div class="tarjeta-cuerpo">
        <div class="grilla-4">
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Salida Programada</span>
                <strong style="font-size: 1.05rem;"><?= date('d/m/Y - h:i A', strtotime($viajeProximo['fechaSalida'])) ?></strong>
            </div>
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Llegada Aproximada</span>
                <strong style="font-size: 1.05rem;"><?= date('d/m/Y - h:i A', strtotime($viajeProximo['fechaLlegadaEstimada'])) ?></strong>
            </div>
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Asiento / Bus</span>
                <strong style="font-size: 1.05rem;">Asiento #<?= htmlspecialchars($viajeProximo['numeroAsiento']) ?> &middot; <?= htmlspecialchars($viajeProximo['placa']) ?></strong>
            </div>
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Tarifa / Estado</span>
                <strong style="font-size: 1.05rem;">S/ <?= number_format((float)$viajeProximo['precioCobrado'], 2) ?></strong> <span class="badge badge-<?= $viajeProximo['estadoBoleto'] === 'vendido' ? 'exito' : 'error' ?>"><?= htmlspecialchars($viajeProximo['estadoBoleto']) ?></span>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<h2 style="margin-top: var(--espacio-xl); margin-bottom: var(--espacio-md);">Historial de Viajes Realizados</h2>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>Código Boleto</th>
                <th>Ruta (Origen &rarr; Destino)</th>
                <th>Salida</th>
                <th>Llegada Est.</th>
                <th>Asiento</th>
                <th>Precio</th>
                <th>Estado Viaje</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($viajes)): ?>
                <tr><td colspan="8" class="estado-vacio">
                    <h3>Aún no tienes viajes registrados</h3>
                    <p class="texto-suave">Cuando adquieras un boleto en cualquiera de nuestras sedes, aparecerá aquí con su horario y ruta.</p>
                </td></tr>
            <?php else: ?>
                <?php foreach ($viajes as $viaje): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($viaje['codigo']) ?></strong></td>
                        <td><strong><?= htmlspecialchars($viaje['ciudadOrigen']) ?></strong> &rarr; <strong><?= htmlspecialchars($viaje['ciudadDestino']) ?></strong></td>
                        <td><?= date('d/m/Y h:i A', strtotime($viaje['fechaSalida'])) ?></td>
                        <td><?= date('d/m/Y h:i A', strtotime($viaje['fechaLlegadaEstimada'])) ?></td>
                        <td>Asiento #<?= (int)$viaje['numeroAsiento'] ?></td>
                        <td>S/ <?= number_format($viaje['precioCobrado'], 2) ?></td>
                        <td><span class="badge badge-<?= $viaje['estadoViaje'] == 'programado' ? 'info' : ($viaje['estadoViaje'] == 'en_curso' ? 'advertencia' : ($viaje['estadoViaje'] == 'cancelado' ? 'error' : 'exito')) ?>"><?= ucfirst(str_replace('_', ' ', $viaje['estadoViaje'])) ?></span></td>
                        <td>
                            <div class="tabla-acciones">
                                <a href="index.php?area=cliente&c=viaje&a=detalle&id=<?= (int)$viaje['idBoleto'] ?>" class="btn btn-borde btn-sm">Ver detalle</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>