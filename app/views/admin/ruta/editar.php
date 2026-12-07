<div class="encabezado-pagina">
    <div>
        <h1>Editar Ruta</h1>
    </div>
    <a href="index.php?area=admin&c=ruta&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos de la Ruta</h3>
    </div>
    <form action="index.php?area=admin&c=ruta&a=actualizar&id=<?= htmlspecialchars($ruta['idRuta']) ?>" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-2">
                <div class="form-grupo">
                    <label for="idSedeOrigen" class="form-etiqueta">Sede de Origen *</label>
                    <select id="idSedeOrigen" name="idSedeOrigen" class="form-control" required>
                        <option value="">Seleccione sede de origen...</option>
                        <?php foreach($sedes as $sede): ?>
                            <option value="<?= htmlspecialchars($sede['idSede']) ?>" <?= htmlspecialchars($sede['idSede']) === htmlspecialchars($ruta['idSedeOrigen']) ? 'selected' : '' ?> ><?= htmlspecialchars($sede['nombre']) ?> (<?= htmlspecialchars($sede['ciudad']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="idSedeDestino" class="form-etiqueta">Sede de Destino *</label>
                    <select id="idSedeDestino" name="idSedeDestino" class="form-control" required>
                        <option value="">Seleccione sede de destino...</option>
                        <?php foreach($sedes as $sede): ?>
                            <option value="<?= htmlspecialchars($sede['idSede']) ?>" <?= htmlspecialchars($sede['idSede']) === htmlspecialchars($ruta['idSedeDestino']) ? 'selected' : '' ?> ><?= htmlspecialchars($sede['nombre']) ?> (<?= htmlspecialchars($sede['ciudad']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-ayuda">Debe ser distinta a la sede de origen</span>
                </div>
            </div>

            <div class="grilla-4">
                <div class="form-grupo">
                    <label for="distancia" class="form-etiqueta">Distancia (km) *</label>
                    <input
                        type="number"
                        id="distancia"
                        name="distancia"
                        class="form-control"
                        step="0.1"
                        min="1"
                        max="99999.9"
                        value="<?= htmlspecialchars($ruta['distanciaKm']) ?>"
                        placeholder="Ej. 560.0"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="duracion" class="form-etiqueta">Duración (minutos) *</label>
                    <input
                        type="number"
                        id="duracion"
                        name="duracion"
                        class="form-control"
                        min="15"
                        step="1"
                        placeholder="Ej. 540"
                        value="<?= htmlspecialchars($ruta['duracionMin']) ?>"
                        required
                    >
                    <span class="form-ayuda">Se usará para calcular la llegada estimada</span>
                </div>

                <div class="form-grupo">
                    <label for="precioBase" class="form-etiqueta">Precio Base (S/) *</label>
                    <input
                        type="number"
                        id="precioBase"
                        name="precioBase"
                        class="form-control"
                        step="0.01"
                        min="1"
                        placeholder="Ej. 75.00"
                        value="<?= htmlspecialchars($ruta['precioBase']) ?>"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="estado" class="form-etiqueta">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="activa" <?= htmlspecialchars($ruta['estado']) === 'activa' ? 'selected' : '' ?> >Activa</option>
                        <option value="inactiva" <?= htmlspecialchars($ruta['estado']) === 'inactiva' ? 'selected' : '' ?> >Inactiva</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=admin&c=ruta&a=index" class="btn btn-borde">Cancelar</a>
            <button type="submit" class="btn btn-primario">Guardar Ruta</button>
        </div>
    </form>
</div>