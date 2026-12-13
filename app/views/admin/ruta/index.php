<div class="encabezado-pagina">
    <div>
        <h1>Gestión de Rutas</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Administración de tramos origen-destino, distancias, tiempos estimados y tarifas base</p>
    </div>
    <a href="index.php?area=admin&c=ruta&a=crear" class="btn btn-primario">+ Nueva Ruta</a>
</div>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Sede Origen</th>
                <th>Sede Destino</th>
                <th>Distancia</th>
                <th>Duración Est.</th>
                <th>Precio Base</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($rutas as $ruta): ?>
            <tr>
                <td><?= htmlspecialchars($ruta['idRuta']) ?></td>
                <td><?= htmlspecialchars($ruta['sedeOrigen']) ?></td>
                <td><?= htmlspecialchars($ruta['sedeDestino']) ?></td>
                <td><?= htmlspecialchars($ruta['distancia']) ?> km</td>
                <td><?= htmlspecialchars($ruta['duracion']) ?> min</td>
                <td>S/ <?= htmlspecialchars($ruta['precioBase']) ?></td>
                <td>
                    <?php if ($ruta['estado'] === 'activa'): ?>
                        <span class="badge badge-exito">Activa</span>
                    <?php else: ?>
                        <span class="badge badge-error">Inactiva</span>
                    <?php endif; ?>
                </td>
                <td class="acciones">
                    <a href="index.php?area=admin&c=ruta&a=editar&id=<?= $ruta['idRuta'] ?>" class="btn btn-secundario">
                      <span class="material-symbols-outlined">edit</span>
                    </a>
                    <form action="index.php?area=admin&c=ruta&a=eliminar&id=<?= $ruta['idRuta'] ?>" method="POST" style="display:inline" onsubmit="return confirm('¿Está seguro de eliminar esta ruta?')"><button type="submit" class="btn btn-peligro"><span class="material-symbols-outlined">delete</span></button></form>
                </td>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>