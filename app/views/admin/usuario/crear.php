<div class="encabezado-pagina">
    <div>
        <h1>Registrar Nuevo Usuario</h1>
    </div>
    <a href="index.php?area=admin&c=usuario&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos del Usuario</h3>
    </div>
    <form action="index.php?area=admin&c=usuario&a=guardar" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-4">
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
                    <label for="apPaterno" class="form-etiqueta">Apellido Paterno *</label>
                    <input
                        type="text"
                        id="apPaterno"
                        name="apPaterno"
                        class="form-control"
                        placeholder="Ej. Paredes"
                        maxlength="80"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="apMaterno" class="form-etiqueta">Apellido Materno *</label>
                    <input
                        type="text"
                        id="apMaterno"
                        name="apMaterno"
                        class="form-control"
                        placeholder="Ej. Rojas"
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
                        <?php foreach($roles as $rol => $nombreRol): ?>
                            <option value="<?= htmlspecialchars($rol) ?>">
                                <?= htmlspecialchars(ucfirst($nombreRol)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="sede_id" class="form-etiqueta">Sede Asignada</label>
                    <select id="sede_id" name="sede_id" class="form-control">
                        <option value="">Ninguna (Solo aplica a vendedores)</option>
                        <?php foreach($sedes as $sede): ?>
                            <option value="<?= htmlspecialchars($sede['id']) ?>">
                                <?= htmlspecialchars($sede['nombre']) ?> (<?= htmlspecialchars($sede['ubicacion']) ?>)
                            </option>
                        <?php endforeach; ?>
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