<div class="encabezado-pagina">
    <div>
        <h1>Editar Sede</h1>
    </div>
    <a href="index.php?area=admin&c=sede&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos del Terrapuerto</h3>
    </div>
    <form action="index.php?area=admin&c=sede&a=actualizar&id=<?= $sedeEncontrada['idSede'] ?>" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-2">
                <div class="form-grupo">
                    <label for="nombre" class="form-etiqueta">Nombre de la Sede *</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control"
                        placeholder="Ej. Terminal Plaza Norte"
                        maxlength="100"
                        value="<?= htmlspecialchars((string)$sedeEncontrada['nombre']) ?>"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="ciudad" class="form-etiqueta">Ciudad *</label>
                    <input
                        type="text"
                        id="ciudad"
                        name="ciudad"
                        class="form-control"
                        placeholder="Ej. Lima"
                        maxlength="80"
                        value="<?= htmlspecialchars((string)$sedeEncontrada['ciudad']) ?>"
                        required
                    >
                </div>
            </div>

            <div class="grilla-2">
                <div class="form-grupo">
                    <label for="direccion" class="form-etiqueta">Dirección</label>
                    <input
                        type="text"
                        id="direccion"
                        name="direccion"
                        class="form-control"
                        placeholder="Ej. Av. Túpac Amaru 6899"
                        maxlength="150"
                        value="<?= htmlspecialchars((string)$sedeEncontrada['direccion']) ?>"
                    >
                </div>

                <div class="form-grupo">
                    <label for="telefono" class="form-etiqueta">Teléfono</label>
                    <input
                        type="tel"
                        id="telefono"
                        name="telefono"
                        class="form-control"
                        placeholder="Ej. 01-614-2000"
                        maxlength="20"
                        value="<?= htmlspecialchars((string)$sedeEncontrada['telefono']) ?>"
                    >
                </div>
            </div>

            <div class="grilla-3">
                <div class="form-grupo">
                    <label for="latitud" class="form-etiqueta">Latitud *</label>
                    <input
                        type="number"
                        id="latitud"
                        name="latitud"
                        class="form-control"
                        step="0.0000001"
                        min="-90"
                        max="90"
                        placeholder="Ej. -12.0069440"
                        value="<?= htmlspecialchars((string)$sedeEncontrada['latitud']) ?>"
                        required
                    >
                    <span class="form-ayuda">Valor decimal entre -90 y 90</span>
                </div>

                <div class="form-grupo">
                    <label for="longitud" class="form-etiqueta">Longitud *</label>
                    <input
                        type="number"
                        id="longitud"
                        name="longitud"
                        class="form-control"
                        step="0.0000001"
                        min="-180"
                        max="180"
                        placeholder="Ej. -77.0588890"
                        value="<?= htmlspecialchars((string)$sedeEncontrada['longitud']) ?>"
                        required
                    >
                    <span class="form-ayuda">Valor decimal entre -180 y 180</span>
                </div>

                <div class="form-grupo">
                    <label for="estado" class="form-etiqueta">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="activa" <?= $sedeEncontrada['estado'] == 'activa' ? 'selected': ''?> >Activa</option>
                        <option value="inactiva" <?= $sedeEncontrada['estado'] == 'inactiva' ? 'selected': ''?> >Inactiva</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=admin&c=sede&a=index" class="btn btn-borde">Cancelar</a>
            <button type="submit" class="btn btn-primario">Guardar Sede</button>
        </div>
    </form>
</div>
