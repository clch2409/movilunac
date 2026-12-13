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
            <option value="all">Todos los roles</option>
            <?php foreach($roles as $rol => $nombreRol): ?>
                <option value="<?= htmlspecialchars($rol) ?>">
                    <?= htmlspecialchars(ucfirst($nombreRol)) ?>
                </option>
            <?php endforeach; ?>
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
                <th>DNI</th>
                <th>Correo Electrónico</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Sede Asignada</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['idUsuario']) ?></td>
                    <td class="celda-truncada" title="<?= empty($usuario['nombres']) ? htmlspecialchars($usuario['nombreUsuario']) : htmlspecialchars($usuario['nombres']) . ' ' . htmlspecialchars($usuario['apPaterno']) . ' ' . htmlspecialchars($usuario['apMaterno'] ?? '') ?>">
                        <strong>
                            <?= empty($usuario['nombres']) ? htmlspecialchars($usuario['nombreUsuario']) : htmlspecialchars($usuario['nombres']) . ' ' . htmlspecialchars($usuario['apPaterno']) . ' ' . htmlspecialchars($usuario['apMaterno'] ?? '') ?>
                        </strong>
                    </td>
                    <td><?= !empty($usuario['dni']) ? htmlspecialchars($usuario['dni']) : '—' ?></td>
                    <td><?= !empty($usuario['email']) ? htmlspecialchars($usuario['email']) : '—' ?></td>
                    <td><?= !empty($usuario['telefono']) ? htmlspecialchars($usuario['telefono']) : '—' ?></td>
                    <td><span class="badge <?= $usuario['nombreRol'] === 'admin' ? 'badge-exito' : ($usuario['nombreRol'] === 'vendedor' ? 'badge-advertencia' : 'badge-neutro') ?>"><?= htmlspecialchars($usuario['nombreRol']) ?></span></td>
                    <td><?= htmlspecialchars($usuario['sede'] ?? '—') ?></td>
                    <td><span class="badge <?= $usuario['estado'] === 'activo' ? 'badge-exito' : 'badge-error' ?>"><?= htmlspecialchars($usuario['estado']) ?></span></td>
                    <td>
                        <div class="tabla-acciones">
                            <a href="index.php?area=admin&c=usuario&a=editar&id=<?= $usuario['idUsuario'] ?>" class="btn btn-secundario btn-sm">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            <form action="index.php?area=admin&c=usuario&a=eliminar&id=<?= $usuario['idUsuario'] ?>" method="POST">
                                <button type="submit" class="btn btn-peligro btn-sm">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>