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
    <form action="index.php?area=admin&c=ruta&a=guardar" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-2">
                <div class="form-grupo">
                    <label for="sede_origen_id" class="form-etiqueta">Sede de Origen *</label>
                    <select id="sede_origen_id" name="sede_origen_id" class="form-control" required>
                        <option value="">Seleccione sede de origen...</option>
                        <option value="1">Terminal Plaza Norte (Lima)</option>
                        <option value="2">Terrapuerto Trujillo (Trujillo)</option>
                        <option value="3">Terminal Terrestre Arequipa (Arequipa)</option>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="sede_destino_id" class="form-etiqueta">Sede de Destino *</label>
                    <select id="sede_destino_id" name="sede_destino_id" class="form-control" required>
                        <option value="">Seleccione sede de destino...</option>
                        <option value="1">Terminal Plaza Norte (Lima)</option>
                        <option value="2">Terrapuerto Trujillo (Trujillo)</option>
                        <option value="3">Terminal Terrestre Arequipa (Arequipa)</option>
                    </select>
                    <span class="form-ayuda">Debe ser distinta a la sede de origen</span>
                </div>
            </div>

            <div class="grilla-4">
                <div class="form-grupo">
                    <label for="distancia_km" class="form-etiqueta">Distancia (km) *</label>
                    <input
                        type="number"
                        id="distancia_km"
                        name="distancia_km"
                        class="form-control"
                        step="0.1"
                        min="1"
                        max="99999.9"
                        placeholder="Ej. 560.0"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="duracion_min" class="form-etiqueta">Duración (minutos) *</label>
                    <input
                        type="number"
                        id="duracion_min"
                        name="duracion_min"
                        class="form-control"
                        min="15"
                        step="1"
                        placeholder="Ej. 540"
                        required
                    >
                    <span class="form-ayuda">Se usará para calcular la llegada estimada</span>
                </div>

                <div class="form-grupo">
                    <label for="precio_base" class="form-etiqueta">Precio Base (S/) *</label>
                    <input
                        type="number"
                        id="precio_base"
                        name="precio_base"
                        class="form-control"
                        step="0.01"
                        min="1"
                        placeholder="Ej. 75.00"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="estado" class="form-etiqueta">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="activa" selected>Activa</option>
                        <option value="inactiva">Inactiva</option>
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