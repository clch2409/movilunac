<div class="encabezado-pagina">
    <div>
        <h1>Selección de Asiento</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Paso 3 de 4 &middot; Haga clic en un asiento disponible para asignarlo al pasajero</p>
    </div>
    <a href="index.php?area=vendedor&c=venta&a=documento&id=<?= (int)$viajeEncontrado['idViaje'] ?>&documento=<?= urlencode($clienteEncontrado['dni']) ?>" class="btn btn-borde">&larr; Volver a cliente</a>
</div>

<div class="grilla-detalle-sede">
    <div>
        <div class="tarjeta" style="border-top: 3px solid var(--color-primario);">
            <div class="tarjeta-cabecera">
                <h3>Resumen de la Venta</h3>
                <span class="badge badge-info">Viaje #<?= (int)$viajeEncontrado['idViaje'] ?></span>
            </div>
            <div class="tarjeta-cuerpo">
                <ul class="lista-detalle">
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Pasajero</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($clienteEncontrado['nombres'] . ' ' . $clienteEncontrado['apPaterno'] . ' ' . ($clienteEncontrado['apMaterno'] ?? '')) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Documento</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($clienteEncontrado['dni']) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Ruta</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($viajeEncontrado['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($viajeEncontrado['ciudadDestino']) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Salida</span>
                        <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($viajeEncontrado['fechaSalida'])) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Bus / Servicio</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($viajeEncontrado['placaBus']) ?> (<?= htmlspecialchars(ucfirst($viajeEncontrado['tipoBus'])) ?>)</span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Asiento Elegido</span>
                        <span class="lista-detalle-valor" id="texto-asiento-elegido">Ninguno seleccionado</span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Total a Pagar</span>
                        <span class="lista-detalle-valor" style="font-size: 1.1rem; color: var(--color-primario);">S/ <?= number_format((float)$viajeEncontrado['precio'], 2) ?></span>
                    </li>
                </ul>
            </div>

            <form action="index.php?area=vendedor&c=venta&a=pago" method="POST">
                <input type="hidden" name="viaje_id" value="<?= (int)$viajeEncontrado['idViaje'] ?>">
                <input type="hidden" name="cliente_id" value="<?= (int)$clienteEncontrado['idcliente'] ?>">
                <input type="hidden" name="cliente_documento" value="<?= htmlspecialchars($clienteEncontrado['dni']) ?>">
                <input type="hidden" id="asiento_id" name="asiento_id" value="">
                <input type="hidden" id="asiento_numero" name="asiento_numero" value="">

                <div class="tarjeta-pie">
                    <button type="submit" id="btn-continuar-pago" class="btn btn-primario" style="width: 100%;" disabled>
                        Continuar al Pago &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h3>Croquis del Bus (<?= (int)$viajeEncontrado['asientosDisponibles'] ?> libres)</h3>
            <div class="bus-leyenda">
                <span class="bus-leyenda-item">
                    <span class="bus-leyenda-color" style="background-color: var(--color-exito-fondo); border-color: var(--color-exito);"></span> Libre
                </span>
                <span class="bus-leyenda-item">
                    <span class="bus-leyenda-color" style="background-color: var(--color-error-fondo); border-color: var(--color-error);"></span> Ocupado
                </span>
                <span class="bus-leyenda-item">
                    <span class="bus-leyenda-color" style="background-color: var(--color-primario); border-color: var(--color-primario-oscuro);"></span> Seleccionado
                </span>
            </div>
        </div>
        <div class="tarjeta-cuerpo">
            <div class="bus-croquis">
                <div class="bus-cabina">
                    <span>Frente / Conductor</span>
                    <span>Puerta</span>
                </div>

                <div class="bus-grilla-asientos" id="cuadricula-asientos">
                    <?php foreach ($asientosBus as $indice => $asiento): ?>
                        <?php
                            $numero = (int)$asiento['numero'];
                            $numeroFormateado = str_pad((string)$numero, 2, '0', STR_PAD_LEFT);
                            $estaOcupado = in_array($numero, $boletosOcupados, true);
                        ?>
                        <?php if ($estaOcupado): ?>
                            <button type="button" class="asiento-item asiento-ocupado" disabled title="Asiento ocupado">
                                <?= $numeroFormateado ?>
                            </button>
                        <?php else: ?>
                            <button
                                type="button"
                                class="asiento-item asiento-libre"
                                data-id="<?= (int)$asiento['idAsiento'] ?>"
                                data-numero="<?= $numeroFormateado ?>"
                            >
                                <?= $numeroFormateado ?>
                            </button>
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