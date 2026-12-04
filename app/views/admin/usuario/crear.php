<div class="encabezado-pagina">
    <div>
        <h1>Registrar Nuevo Usuario</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Complete los datos personales y credenciales de acceso</p>
    </div>
    <a href="index.php?area=admin&c=usuario&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos del Usuario</h3>
    </div>
    <form action="index.php?area=admin&c=usuario&a=guardar" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-3">
                <div class="form-grupo">
                    <label for="nombre" class="form-etiqueta">Nombres *</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control"
                        placeholder="Ej. Lucía"
                        maxlength="80"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="apellido" class="form-etiqueta">Apellidos *</label>
                    <input
                        type="text"
                        id="apellido"
                        name="apellido"
                        class="form-control"
                        placeholder="Ej. Paredes Rojas"
                        maxlength="80"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="documento" class="form-etiqueta">Documento (DNI / CE) *</label>
                    <input
                        type="text"
                        id="documento"
                        name="documento"
                        class="form-control"
                        placeholder="Ej. 72345618"
                        maxlength="20"
                        required
                    >
                </div>
            </div>

            <div class="grilla-3">
                <div class="form-grupo">
                    <label for="email" class="form-etiqueta">Correo Electrónico *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Ej. lparedes@movilunac.pe"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="telefono" class="form-etiqueta">Teléfono</label>
                    <input
                        type="tel"
                        id="telefono"
                        name="telefono"
                        class="form-control"
                        placeholder="Ej. 912345678"
                        maxlength="20"
                    >
                </div>

                <div class="form-grupo">
                    <label for="password" class="form-etiqueta">Contraseña *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Mínimo 6 caracteres"
                        required
                    >
                </div>
            </div>

            <div class="grilla-3">
                <div class="form-grupo">
                    <label for="rol" class="form-etiqueta">Rol *</label>
                    <select id="rol" name="rol" class="form-control" required>
                        <option value="cliente" selected>Cliente</option>
                        <option value="vendedor">Vendedor</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="sede_id" class="form-etiqueta">Sede Asignada</label>
                    <select id="sede_id" name="sede_id" class="form-control">
                        <option value="">Ninguna (Solo aplica a vendedores)</option>
                        <option value="1">Terminal Plaza Norte (Lima)</option>
                        <option value="2">Terrapuerto Trujillo (Trujillo)</option>
                        <option value="3">Terminal Terrestre Arequipa (Arequipa)</option>
                    </select>
                    <span class="form-ayuda">Obligatorio si el rol seleccionado es Vendedor</span>
                </div>

                <div class="form-grupo">
                    <label for="estado" class="form-etiqueta">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="activo" selected>Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=admin&c=usuario&a=index" class="btn btn-borde">Cancelar</a>
            <button type="submit" class="btn btn-primario">Guardar Usuario</button>
        </div>
    </form>
</div>