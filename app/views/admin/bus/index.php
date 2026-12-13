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
                    <td><strong><?= htmlspecialchars((string)$bus['placa']) ?></strong></td>
                    <td><?= htmlspecialchars((string)$bus['marca']) ?> / <?= htmlspecialchars((string)$bus['modelo']) ?></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars((string)$bus['tipo']) ?></span></td>
                    <td><?= htmlspecialchars((string)$bus['capacidad']) ?> asientos</td>
                    <td><?= htmlspecialchars((string)$bus['nombreSede']) ?></td>
                    <td>
                        <span class="badge <?= $bus['estado'] === 'disponible' ? 'badge-exito' : ($bus['estado'] === 'en_viaje' ? 'badge-advertencia' : 'badge-error') ?>">
                            <?= htmlspecialchars((string)$bus['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="tabla-acciones">
                            <a href="index.php?area=admin&c=bus&a=editar&id=<?= $bus['idBus'] ?>" class="btn btn-secundario btn-sm">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            <form action="index.php?area=admin&c=bus&a=eliminar&id=<?= $bus['idBus'] ?>" method="POST">
                                <button type="submit" class="btn btn-peligro btn-sm">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            </form>
                            <a href="index.php?area=admin&c=bus&a=detalle&id=<?= $bus['idBus'] ?>" class="btn btn-borde btn-sm">
                                <span class="material-symbols-outlined">seat_read</span>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>