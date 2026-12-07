
<div class="encabezado-pagina">
    <div>
        <h1>Editar Viaje #1</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Modifique los horarios, unidad asignada, tarifa o estado del viaje</p>
    </div>
    <a href="index.php?area=admin&c=viaje&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos del Viaje</h3>
        <span class="badge badge-info"><?= htmlspecialchars($viaje['estado']) ?></span>
    </div>
    <form action="index.php?area=admin&c=viaje&a=actualizar&id=<?= $viaje['idViaje'] ?>" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-2">
                <div class="form-grupo">
                    <label for="idRuta" class="form-etiqueta">Ruta *</label>
                    <select id="idRuta" name="idRuta" class="form-control" required>
                        <?php foreach($rutas as $ruta): ?>
                            <option value="<?= $ruta['idRuta'] ?>" <?= $ruta['idRuta'] == $viaje['idRuta'] ? 'selected' : '' ?> >
                                <?= htmlspecialchars($ruta['sedeOrigen']) ?> &rarr; <?= htmlspecialchars($ruta['sedeDestino']) ?> - <?= obtenerHora(htmlspecialchars($ruta['duracion'])) . " - " . "S/. " . htmlspecialchars($ruta['precioBase']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="idBus" class="form-etiqueta">Bus Asignado *</label>
                    <select id="idBus" name="idBus" class="form-control" required>
                        <?php foreach($buses as $bus): ?>
                            <option value="<?= $bus['idBus'] ?>" <?= $bus['idBus'] == $viaje['idBus'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($bus['placa']) ?> - <?= htmlspecialchars($bus['tipo']) ?> (<?= htmlspecialchars($bus['capacidad']) ?> asientos)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grilla-2">
                <div class="form-grupo">
                    <label for="idConductor" class="form-etiqueta">Conductor Asignado *</label>
                    <select id="idConductor" name="idConductor" class="form-control" required>
                        <?php foreach($conductores as $conductor): ?>
                            <option value="<?= $conductor['idConductor'] ?>" <?= $conductor['idConductor'] == $viaje['idConductor'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($conductor['nombres']) ?> <?= htmlspecialchars($conductor['apPaterno']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="fechaSalida" class="form-etiqueta">Fecha y Hora de Salida *</label>
                    <input
                        type="datetime-local"
                        id="fechaSalida"
                        name="fechaSalida"
                        class="form-control"
                        value="<?= date('Y-m-d\TH:i', strtotime($viaje['fechaSalida'])) ?>"
                        required
                    >
                    <span class="form-ayuda">La llegada estimada se calcula automáticamente según la ruta</span>
                </div>

                <div class="form-grupo">
                    <label for="precio" class="form-etiqueta">Precio del Boleto (S/) *</label>
                    <input
                        type="number"
                        id="precio"
                        name="precio"
                        class="form-control"
                        step="0.01"
                        min="1"
                        value="<?= htmlspecialchars($viaje['precio']) ?>"
                        placeholder="Ej. 75.00"
                    >
                    <span class="form-ayuda">Puede agregar un precio, sino, se dejará el precio base de la ruta seleccionada</span>
                </div>
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=admin&c=viaje&a=index" class="btn btn-borde">Cancelar</a>
            <button type="submit" class="btn btn-primario">Programar Viaje</button>
        </div>
    </form>
</div>