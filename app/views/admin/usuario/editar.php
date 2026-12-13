<div class="encabezado-pagina">
    <div>
        <h1>Editar Usuario</h1>
    </div>
    <a href="index.php?area=admin&c=usuario&a=index" class="btn btn-borde">&larr; Volver al listado</a>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>Datos del Usuario</h3>
    </div>
    <form action="index.php?area=admin&c=usuario&a=actualizar&id=<?= $usuario['idUsuario'] ?>" method="POST">
        <div class="tarjeta-cuerpo">
            <div class="grilla-4">
                <div class="form-grupo">
                    <label for="nombres" class="form-etiqueta">Nombres *</label>
                    <input
                        type="text"
                        id="nombres"
                        name="nombres"
                        class="form-control"
                        placeholder="Ej. Lucía"
                        maxlength="80"
                        value="<?= htmlspecialchars($usuario['nombres']) ?>"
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
                        value="<?= htmlspecialchars($usuario['apPaterno']) ?>"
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
                        value="<?= htmlspecialchars($usuario['apMaterno']) ?>"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="dni" class="form-etiqueta">DNI *</label>
                    <input
                        type="text"
                        id="dni"
                        name="dni"
                        class="form-control"
                        placeholder="Ej. 72345618"
                        maxlength="8"
                        value="<?= htmlspecialchars($usuario['dni']) ?>"
                        required
                    >
                </div>
            </div>

            <div class="grilla-4">
                <div class="form-grupo">
                    <label for="email" class="form-etiqueta">Correo Electrónico *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Ej. lparedes@movilunac.pe"
                        maxlength="100"
                        value="<?= htmlspecialchars($usuario['email']) ?>"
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
                        value="<?= htmlspecialchars($usuario['telefono']) ?>"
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
                    >
                </div>
                <div class="form-grupo">
                    <label for="estado" class="form-etiqueta">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="activo" <?= $usuario['estado'] == 'activo' ? 'selected' : '' ?> >Activo</option>
                        <option value="inactivo" <?= $usuario['estado'] == 'inactivo' ? 'selected' : '' ?> >Inactivo</option>
                    </select>
                </div>
                
            </div>

            <div class="grilla-3">
                <input type="hidden" id="idRol" name="idRol" value="<?= $usuario['idRol'] ?>">

                <div class="form-grupo" id="form-group-sede">
                    <label for="idSede" class="form-etiqueta">Sede Asignada</label>
                    <select id="idSede" name="idSede" class="form-control" required>
                        <?php foreach($sedes as $sede): ?>
                            <option value="<?= htmlspecialchars($sede['idSede']) ?>" <?= $usuario['idSede'] == $sede['idSede'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($sede['nombre']) ?> (<?= htmlspecialchars($sede['direccion']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-ayuda">Obligatorio si el rol seleccionado es Vendedor</span>
                </div>
                <div class="form-grupo" id="fechaContratacion">
                    <label for="fecha-contratacion" class="form-etiqueta">Fecha de Contratación *</label>
                    <input
                        type="date"
                        id="fecha-contratacion"
                        name="fechaContratacion"
                        class="form-control"
                        value="<?= htmlspecialchars((string)($usuario['fechaContratacion'] ?? '')) ?>"
                        required
                    >
                </div>
                
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=admin&c=usuario&a=index" class="btn btn-borde">Cancelar</a>
            <button type="submit" class="btn btn-primario">Guardar Usuario</button>
        </div>
    </form>
</div>