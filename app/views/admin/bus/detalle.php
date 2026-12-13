<div class="encabezado-pagina">
    <div>
        <h1>Detalle de Bus: <?= htmlspecialchars((string)$bus['placa']) ?></h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Especificaciones técnicas y distribución de asientos generados</p>
    </div>
    <div style="display: flex; gap: var(--espacio-sm); flex-wrap: wrap;">
        <a href="index.php?area=admin&c=bus&a=editar&id=<?=$bus['idBus']?>" class="btn btn-secundario">Editar Bus</a>
        <a href="index.php?area=admin&c=bus&a=index" class="btn btn-borde">&larr; Volver al listado</a>
    </div>
</div>

<div class="grilla-detalle-sede">
    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h3>Datos de la Unidad</h3>
            <span class="badge badge-exito">Disponible</span>
        </div>
        <div class="tarjeta-cuerpo">
            <ul class="lista-detalle">
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">ID Bus</span>
                    <span class="lista-detalle-valor">#<?=$bus['idBus']?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Placa</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars((string)$bus['placa']) ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Marca</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars((string)$bus['marca']) ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Modelo</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars((string)$bus['modelo']) ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Tipo</span>
                    <span class="lista-detalle-valor"><span class="badge badge-info"><?= htmlspecialchars((string)$bus['tipo']) ?></span></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Capacidad Total</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars((string)$bus['capacidad']) ?> asientos</span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Sede Base</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars((string)$bus['nombreSede']) ?></span>
                </li>
            </ul>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h3>Mapa de Asientos (<?= htmlspecialchars((string)$bus['capacidad']) ?>)</h3>
            <div class="bus-leyenda">
                <span class="bus-leyenda-item"><span class="bus-leyenda-color"></span> Asiento registrado</span>
            </div>
        </div>
        <div class="tarjeta-cuerpo">
            <div class="bus-croquis">
                <div class="bus-cabina">
                    <span>Frente / Conductor</span>
                    <span>Puerta</span>
                </div>

                <div class="bus-grilla-asientos">
                    <?php foreach ($asientos as $indice => $asiento): ?>
                        <?php if ($indice < 10): ?>
                            <div class="asiento-item">0<?= $indice + 1 ?></div>
                        <?php else: ?>
                            <div class="asiento-item"><?= $indice + 1 ?></div>
                        <?php endif; ?>
                        <?php if (($indice + 1) % 4 === 2): ?>
                            <div class="bus-pasillo"></div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>