<div class="encabezado-pagina">
    <div>
        <h1>Registrar Nuevo Bus</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Complete los datos de la unidad; los asientos se generarán automáticamente</p>
    </div>
    <a href="index.php?area=admin&c=bus&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos de la Unidad</h3>
    </div>
    <form action="index.php?area=admin&c=bus&a=guardar" method="POST">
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
                        required
                    >
                </div>
            </div>

            <div class="grilla-4">
                <div class="form-grupo">
                    <label for="tipo" class="form-etiqueta">Tipo de Servicio *</label>
                    <select id="tipo" name="tipo" class="form-control" required>
                        <option value="normal" selected>Normal</option>
                        <option value="ejecutivo">Ejecutivo</option>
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
                        placeholder="Ej. 40"
                        required
                    >
                    <span class="form-ayuda">Se crearán del 1 al número indicado</span>
                </div>

                <div class="form-grupo">
                    <label for="sede_id" class="form-etiqueta">Sede Base *</label>
                    <select id="sede_id" name="sede_id" class="form-control" required>
                        <option value="">Seleccione una sede...</option>
                        <option value="1">Terminal Plaza Norte (Lima)</option>
                        <option value="2">Terrapuerto Trujillo (Trujillo)</option>
                        <option value="3">Terminal Terrestre Arequipa (Arequipa)</option>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="estado" class="form-etiqueta">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="disponible" selected>Disponible</option>
                        <option value="en_viaje">En viaje</option>
                        <option value="mantenimiento">Mantenimiento</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=admin&c=bus&a=index" class="btn btn-borde">Cancelar</a>
            <button type="submit" class="btn btn-primario">Guardar Bus y Generar Asientos</button>
        </div>
    </form>
</div>