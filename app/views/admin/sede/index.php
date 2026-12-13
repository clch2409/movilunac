<div class="encabezado-pagina">
    <div>
        <h1>Gestión de Sedes</h1>
    </div>
    <a href="index.php?area=admin&c=sede&a=crear" class="btn btn-primario">+ Nueva Sede</a>
</div>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Ciudad</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Coordenadas</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sedes)): ?>
                <td colspan="8">No hay sedes registradas</td>
            <?php else : ?>
                <?php foreach($sedes as $sede): ?>
                    <tr>
                        <td><?= $sede['idSede'] ?></td>
                        <td><strong><?= htmlspecialchars((string)$sede['nombre']) ?></strong></td>
                        <td><?= htmlspecialchars((string)$sede['ciudad']) ?></td>
                        <td><?= htmlspecialchars((string)$sede['direccion']) ?></td>
                        <td><?= htmlspecialchars((string)$sede['telefono']) ?></td>
                        <td><?= htmlspecialchars((string)$sede['latitud']) ?>, <?= htmlspecialchars((string)$sede['longitud']) ?></td>
                        <td><span class="badge <?= $sede['estado'] == 'activa' ? 'badge-exito' : 'badge-error' ?>"><?= ucfirst($sede['estado']) ?></span></td>
                        <td>
                            <div class="tabla-acciones">
                                <a href="index.php?area=admin&c=sede&a=editar&id=<?= $sede['idSede'] ?>" class="btn btn-secundario btn-sm">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                                <form action="index.php?area=admin&c=sede&a=eliminar&id=<?= $sede['idSede'] ?>" method="POST">
                                    <button type="submit" class="btn btn-peligro btn-sm">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </form>
                                <form action="index.php?area=admin&c=sede&a=detalle&id=<?= $sede['idSede'] ?>" method="POST">
                                    <button type="submit" class="btn btn-secundario btn-sm">
                                        <span class="material-symbols-outlined">directions_bus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
