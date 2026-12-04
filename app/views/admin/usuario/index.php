<div class="encabezado-pagina">
    <div>
        <h1>Gestión de Usuarios</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Administración de clientes, vendedores y administradores del sistema</p>
    </div>
    <a href="index.php?area=admin&c=usuario&a=crear" class="btn btn-primario">+ Nuevo Usuario</a>
</div>

<form action="index.php" method="GET" class="form-filtros">
    <input type="hidden" name="area" value="admin">
    <input type="hidden" name="c" value="usuario">
    <input type="hidden" name="a" value="index">

    <div class="form-grupo">
        <label for="rol" class="form-etiqueta">Filtrar por Rol</label>
        <select id="rol" name="rol" class="form-control">
            <option value="">Todos los roles</option>
            <option value="admin">Administrador</option>
            <option value="vendedor">Vendedor</option>
            <option value="cliente">Cliente</option>
        </select>
    </div>

    <div style="display: flex; gap: var(--espacio-xs);">
        <button type="submit" class="btn btn-primario">Filtrar</button>
        <a href="index.php?area=admin&c=usuario&a=index" class="btn btn-borde">Limpiar</a>
    </div>
</form>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Documento</th>
                <th>Correo Electrónico</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Sede Asignada</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><strong>Carlos Mendoza Quispe</strong></td>
                <td>45891234</td>
                <td>admin@movilunac.pe</td>
                <td>987654321</td>
                <td><span class="badge badge-info">Administrador</span></td>
                <td>—</td>
                <td><span class="badge badge-exito">Activo</span></td>
                <td>
                    <div class="tabla-acciones">
                        <a href="index.php?area=admin&c=usuario&a=editar&id=1" class="btn btn-secundario btn-sm">Editar</a>
                        <form action="index.php?area=admin&c=usuario&a=eliminar&id=1" method="POST">
                            <button type="submit" class="btn btn-peligro btn-sm">Desactivar</button>
                        </form>
                    </div>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td><strong>Lucía Paredes Rojas</strong></td>
                <td>72345618</td>
                <td>lparedes@movilunac.pe</td>
                <td>912345678</td>
                <td><span class="badge badge-advertencia">Vendedor</span></td>
                <td>Terminal Plaza Norte</td>
                <td><span class="badge badge-exito">Activo</span></td>
                <td>
                    <div class="tabla-acciones">
                        <a href="index.php?area=admin&c=usuario&a=editar&id=2" class="btn btn-secundario btn-sm">Editar</a>
                        <form action="index.php?area=admin&c=usuario&a=eliminar&id=2" method="POST">
                            <button type="submit" class="btn btn-peligro btn-sm">Desactivar</button>
                        </form>
                    </div>
                </td>
            </tr>
            <tr>
                <td>3</td>
                <td><strong>Jorge Huamán Soto</strong></td>
                <td>41239876</td>
                <td>jhuaman@correo.com</td>
                <td>998877665</td>
                <td><span class="badge badge-neutro">Cliente</span></td>
                <td>—</td>
                <td><span class="badge badge-error">Inactivo</span></td>
                <td>
                    <div class="tabla-acciones">
                        <a href="index.php?area=admin&c=usuario&a=editar&id=3" class="btn btn-secundario btn-sm">Editar</a>
                        <form action="index.php?area=admin&c=usuario&a=eliminar&id=3" method="POST">
                            <button type="submit" class="btn btn-peligro btn-sm">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>