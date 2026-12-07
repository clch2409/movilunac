<div class="encabezado-pagina">
    <div>
        <h1>Detalle de Sede: <?= $sedeEncontrada['nombre'] ?></h1>
    </div>
    <div style="display: flex; gap: var(--espacio-sm); flex-wrap: wrap;">
        <a href="index.php?area=admin&c=sede&a=editar&id=<?= $sedeEncontrada['idSede'] ?>" class="btn btn-secundario">Editar Sede</a>
        <a href="index.php?area=admin&c=sede&a=index" class="btn btn-borde">&larr; Volver al listado</a>
    </div>
</div>

<div class="grilla-detalle-sede">
    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h3>Datos del Terrapuerto</h3>
            <?php if ($sedeEncontrada['estado'] === 'activo'): ?>
                <span class="badge badge-exito">Activo</span>
            <?php else: ?>
                <span class="badge badge-error">Inactivo</span>
            <?php endif; ?>
        </div>
        <div class="tarjeta-cuerpo">
            <ul class="lista-detalle">
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">ID Sede</span>
                    <span class="lista-detalle-valor">#<?= $sedeEncontrada['idSede'] ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Nombre</span>
                    <span class="lista-detalle-valor"><?= $sedeEncontrada['nombre'] ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Ciudad</span>
                    <span class="lista-detalle-valor"><?= $sedeEncontrada['ciudad'] ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Dirección</span>
                    <span class="lista-detalle-valor"><?= $sedeEncontrada['direccion'] ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Teléfono</span>
                    <span class="lista-detalle-valor"><?= $sedeEncontrada['telefono'] ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Latitud</span>
                    <span class="lista-detalle-valor"><?= $sedeEncontrada['latitud'] ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Longitud</span>
                    <span class="lista-detalle-valor"><?= $sedeEncontrada['longitud'] ?></span>
                </li>
            </ul>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h3>Buses Asignados: <?= count($busesAsignados) ?></h3>
            <!-- <a href="index.php?area=admin&c=bus&a=crear" class="btn btn-primario btn-sm">+ Asignar Bus</a> -->
        </div>
        <div class="tabla-contenedor" style="border: none; border-radius: 0;">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Marca / Modelo</th>
                        <th>Tipo</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($busesAsignados as $bus): ?>
                      <tr>
                          <td><strong><?= $bus['placa'] ?></strong></td>
                          <td><?= $bus['marca'] ?> <?= $bus['modelo'] ?></td>
                          <td><span class="badge badge-info"><?= $bus['tipo'] ?></span></td>
                          <td><?= $bus['capacidad'] ?> asientos</td>
                          <td>
                              <?php if ($bus['estado'] == 'disponible'): ?>
                                  <span class="badge badge-exito"><?= ucfirst($bus['estado']) ?></span>
                              <?php elseif ($bus['estado'] == 'mantenimiento'): ?>
                                  <span class="badge badge-error"><?= ucfirst($bus['estado']) ?></span>
                              <?php else: ?>
                                  <span class="badge badge-info"><?= ucfirst($bus['estado']) ?></span>
                              <?php endif; ?>
                          </td>
                          <td>
                              <div class="tabla-acciones">
                                  <a href="index.php?area=admin&c=bus&a=editar&id=<?= $bus['idBus'] ?>" class="btn btn-borde btn-sm">Ver / Editar</a>
                              </div>
                          </td>
                      </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>