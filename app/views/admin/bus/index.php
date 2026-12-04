<div class="encabezado-pagina">
    <div>
        <h1>Gestión de Buses</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Administración de la flota de buses por sede</p>
    </div>
    <a href="index.php?area=admin&c=bus&a=crear" class="btn btn-primario">+ Nuevo Bus</a>
</div>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Placa</th>
                <th>Marca / Modelo</th>
                <th>Tipo</th>
                <th>Capacidad</th>
                <th>Sede Base</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($buses as $bus): ?>
                <tr>
                    <td><?= $bus['idBus'] ?></td>
                    <td><strong><?= $bus['placa'] ?></strong></td>
                    <td><?= $bus['marca'] ?> / <?= $bus['modelo'] ?></td>
                    <td><span class="badge badge-info"><?= $bus['tipo'] ?></span></td>
                    <td><?= $bus['capacidad'] ?> asientos</td>
                    <td><?= $bus['idSede'] ?></td>
                    <td>
                        <span class="badge <?= $bus['estado'] === 'disponible' ? 'badge-exito' : ($bus['estado'] === 'en_viaje' ? 'badge-advertencia' : 'badge-error') ?>">
                            <?= $bus['estado'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="tabla-acciones">
                            <a href="index.php?area=admin&c=bus&a=editar&id=1" class="btn btn-secundario btn-sm material-symbols-outlined">edit</a>
                            <form action="index.php?area=admin&c=bus&a=eliminar&id=1" method="POST">
                                <button type="submit" class="btn btn-peligro btn-sm material-symbols-outlined">delete</button>
                            </form>
                            <a href="index.php?area=admin&c=bus&a=detalle&id=1" class="btn btn-borde btn-sm material-symbols-outlined">seat_read</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td>2</td>
                <td><strong>C3D-567</strong></td>
                <td>Mercedes-Benz O500</td>
                <td><span class="badge badge-neutro">Normal</span></td>
                <td>48 asientos</td>
                <td>Terrapuerto Trujillo</td>
                <td><span class="badge badge-advertencia">En viaje</span></td>
                <td>
                    <div class="tabla-acciones">
                        <a href="index.php?area=admin&c=bus&a=detalle&id=2" class="btn btn-borde btn-sm">Asientos</a>
                        <a href="index.php?area=admin&c=bus&a=editar&id=2" class="btn btn-secundario btn-sm">Editar</a>
                        <form action="index.php?area=admin&c=bus&a=eliminar&id=2" method="POST">
                            <button type="submit" class="btn btn-peligro btn-sm">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            <tr>
                <td>3</td>
                <td><strong>E5F-890</strong></td>
                <td>Scania K410</td>
                <td><span class="badge badge-info">Ejecutivo</span></td>
                <td>36 asientos</td>
                <td>Terminal Terrestre Arequipa</td>
                <td><span class="badge badge-error">Mantenimiento</span></td>
                <td>
                    <div class="tabla-acciones">
                        <a href="index.php?area=admin&c=bus&a=detalle&id=3" class="btn btn-borde btn-sm">Asientos</a>
                        <a href="index.php?area=admin&c=bus&a=editar&id=3" class="btn btn-secundario btn-sm">Editar</a>
                        <form action="index.php?area=admin&c=bus&a=eliminar&id=3" method="POST">
                            <button type="submit" class="btn btn-peligro btn-sm">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>