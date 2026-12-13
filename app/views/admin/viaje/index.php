<div class="encabezado-pagina">
    <div>
        <h1>Gestión de Viajes</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Programación de salidas, asignación de flota y tarifas por viaje</p>
    </div>
    <a href="index.php?area=admin&c=viaje&a=crear" class="btn btn-primario">+ Programar Viaje</a>
</div>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ruta (Origen &rarr; Destino)</th>
                <th>Conductor</th>
                <th>Bus</th>
                <th>Salida</th>
                <th>Llegada Est.</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($viajes as $viaje): ?>
                <tr>
                    <td><?= htmlspecialchars($viaje['idViaje']) ?></td>
                    <td>
                        <?= htmlspecialchars($viaje['sedeOrigen']) ?> &rarr; <?= htmlspecialchars($viaje['sedeDestino']) ?>
                    </td>
                    <td class="celda-truncada" title="<?= htmlspecialchars($viaje['nombreConductor']) ?> <?= htmlspecialchars($viaje['apellidoConductor']) ?>">
                        <?= htmlspecialchars($viaje['nombreConductor']) ?> <?= htmlspecialchars($viaje['apellidoConductor']) ?>
                    </td>
                    <td class="celda-truncada" title="<?= htmlspecialchars($viaje['placaBus']) ?> - <?= htmlspecialchars($viaje['tipoBus']) ?>">
                        <?= htmlspecialchars($viaje['placaBus']) ?> - <?= htmlspecialchars($viaje['tipoBus']) ?>
                    </td>
                    <td class="celda-truncada" title="<?= date('d/m/Y H:i', strtotime(htmlspecialchars($viaje['fechaSalida']))) ?>">
                        <?= date('d/m/Y H:i', strtotime(htmlspecialchars($viaje['fechaSalida']))) ?>
                    </td>
                    <td class="celda-truncada" title="<?= date('d/m/Y H:i', strtotime(htmlspecialchars($viaje['fechaLlegadaEstimada']))) ?>">
                        <?= date('d/m/Y H:i', strtotime(htmlspecialchars($viaje['fechaLlegadaEstimada']))) ?>
                    </td>
                    <td>S/ <?= number_format($viaje['precio'], 2) ?></td>
                    <td><span id="spanEstado" class="badge badge-<?= $viaje['estado'] == 'programado' ? 'info' : ($viaje['estado'] == 'en_curso' ? 'advertencia' : ($viaje['estado'] == 'cancelado' ? 'error' : 'exito')) ?>"><?= ucfirst(str_replace('_', ' ', $viaje['estado'])) ?></span></td>
                    <td class="tabla-acciones">
                        <?php if ($viaje['estado'] == 'programado'): ?>
                            <a href="index.php?area=admin&c=viaje&a=editar&id=<?= $viaje['idViaje'] ?>" class="btn btn-secundario btn-sm" title="Editar">
                              <span class="material-symbols-outlined">edit</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($viaje['estado'] == 'programado'): ?>
                            <form action="index.php?area=admin&c=viaje&a=cancelar&id=<?= $viaje['idViaje'] ?>" method="POST" style="display:inline" onsubmit="return confirm('¿Está seguro de cancelar este viaje?')"><button type="submit" class="btn btn-peligro btn-sm" title="Cancelar"><span class="material-symbols-outlined">cancel</span></button></form>
                        <?php endif; ?>
                        <?php if ($viaje['estado'] == 'en_curso'): ?>
                            <form action="index.php?area=admin&c=viaje&a=finalizar&id=<?= $viaje['idViaje'] ?>" method="POST" style="display:inline" onsubmit="return confirm('¿Está seguro de finalizar este viaje?')"><button type="submit" class="btn btn-exito btn-sm" title="Finalizar"><span class="material-symbols-outlined">check_circle</span></button></form>
                        <?php endif; ?>
                        <?php if ($viaje['estado'] == 'programado'): ?>
                            <form action="index.php?area=admin&c=viaje&a=iniciar&id=<?= $viaje['idViaje'] ?>" method="POST" style="display:inline" onsubmit="return confirm('¿Está seguro de iniciar este viaje?')"><button type="submit" class="btn btn-primario btn-sm" title="Iniciar"><span class="material-symbols-outlined">play_arrow</span></button></form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>