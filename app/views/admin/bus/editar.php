<div class="encabezado-pagina">
    <div>
        <h1>Editar Bus</h1>
    </div>
    <a href="index.php?area=admin&c=bus&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos de la Unidad</h3>
    </div>
    <form action="index.php?area=admin&c=bus&a=actualizar&id=<?= $bus['idBus'] ?>" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-3">
                <div class="form-grupo">
                    <label for="placa" class="form-etiqueta">Placa *</label>
                    <input
                        type="text"
                        id="placa"
                        name="placa"
                        class="form-control"
                        placeholder="Ej. A1B-234"
                        maxlength="10"
                        value="<?= htmlspecialchars($bus['placa']) ?>"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="marca" class="form-etiqueta">Marca *</label>
                    <input
                        type="text"
                        id="marca"
                        name="marca"
                        class="form-control"
                        placeholder="Ej. Volvo"
                        maxlength="50"
                        value="<?= htmlspecialchars($bus['marca']) ?>"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="modelo" class="form-etiqueta">Modelo *</label>
                    <input
                        type="text"
                        id="modelo"
                        name="modelo"
                        class="form-control"
                        placeholder="Ej. 9800"
                        maxlength="50"
                        value="<?= htmlspecialchars($bus['modelo']) ?>"
                        required
                    >
                </div>
            </div>

            <div class="grilla-4">
                <div class="form-grupo">
                    <label for="tipo" class="form-etiqueta">Tipo de Servicio *</label>
                    <select id="tipo" name="tipo" class="form-control" required>
                        <option value="normal" <?= $bus['tipo'] === 'normal' ? 'selected' : '' ?>>Normal</option>
                        <option value="ejecutivo" <?= $bus['tipo'] === 'ejecutivo' ? 'selected' : '' ?>>Ejecutivo</option>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="capacidad" class="form-etiqueta">Capacidad (Asientos) *</label>
                    <input
                        type="number"
                        id="capacidad"
                        name="capacidad"
                        class="form-control"
                        min="10"
                        max="60"
                        placeholder="No puede actualizar la capacidad"
                        value="<?= htmlspecialchars($bus['capacidad']) ?>"
                        required
                        readonly
                    >
                </div>
                <div class="form-grupo">
                    <label for="idSede" class="form-etiqueta">Sede Base *</label>
                    <select id="sede_id" name="idSede" class="form-control" required>
                        <option value="">Seleccione una sede...</option>
                        <?php foreach ($sedes as $sede): ?>
                            <option value="<?= $sede['idSede'] ?>" <?= $bus['idSede'] === $sede['idSede'] ? 'selected' : '' ?>><?= htmlspecialchars((string)$sede['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="estado" class="form-etiqueta">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <?php foreach (Bus::ESTADOS_BUS as $estado): ?>
                            <option value="<?= $estado ?>" <?= $bus['estado'] === $estado ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $estado)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=admin&c=bus&a=index" class="btn btn-borde">Cancelar</a>
            <button type="submit" class="btn btn-primario">Actualizar Bus</button>
        </div>
    </form>
</div>