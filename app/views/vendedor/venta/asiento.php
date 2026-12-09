<div class="encabezado-pagina">
    <div>
        <h1>Selección de Asiento</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Paso 3 de 4 &middot; Haga clic en un asiento disponible para asignarlo al pasajero</p>
    </div>
    <a href="index.php?area=vendedor&c=venta&a=cliente&id=1" class="btn btn-borde">&larr; Volver a cliente</a>
</div>

<div class="grilla-detalle-sede">
    <div>
        <div class="tarjeta" style="border-top: 3px solid var(--color-primario);">
            <div class="tarjeta-cabecera">
                <h3>Resumen de la Venta</h3>
                <span class="badge badge-info">Viaje #<?= $viajeEncontrado['idViaje'] ?></span>
            </div>
            <div class="tarjeta-cuerpo">
                <ul class="lista-detalle">
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Pasajero</span>
                        <span class="lista-detalle-valor"><?= $clienteEncontrado['nombres'] ?> <?= $clienteEncontrado['apPaterno'] ?> <?= $clienteEncontrado['apMaterno'] ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Documento</span>
                        <span class="lista-detalle-valor"><?= $clienteEncontrado['dni'] ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Ruta</span>
                        <span class="lista-detalle-valor"><?= $viajeEncontrado['ciudadOrigen'] ?> &rarr; <?= $viajeEncontrado['ciudadDestino'] ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Salida</span>
                        <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($viajeEncontrado['fechaSalida'])) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Bus / Servicio</span>
                        <span class="lista-detalle-valor"><?= $viajeEncontrado['placaBus'] ?> / <?= $viajeEncontrado['tipoBus'] ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Asiento Elegido</span>
                        <span class="lista-detalle-valor" id="texto-asiento-elegido">Ninguno seleccionado</span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Total a Pagar</span>
                        <span class="lista-detalle-valor" style="font-size: 1.1rem; color: var(--color-primario);">S/ 75.00</span>
                    </li>
                </ul>
            </div>

            <form action="index.php?area=vendedor&c=venta&a=pago" method="POST">
                <input type="hidden" name="viaje_id" value="1">
                <input type="hidden" name="cliente_id" value="3">
                <input type="hidden" name="cliente_documento" value="41239876">
                <input type="hidden" id="asiento_id" name="asiento_id" value="">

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
            <h3>Croquis del Bus</h3>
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
                    <button type="button" class="asiento-item asiento-libre" data-id="1" data-numero="01">01</button>
                    <button type="button" class="asiento-item asiento-ocupado" disabled>02</button>
                    <div class="bus-pasillo"></div>
                    <button type="button" class="asiento-item asiento-libre" data-id="3" data-numero="03">03</button>
                    <button type="button" class="asiento-item asiento-libre" data-id="4" data-numero="04">04</button>

                    <button type="button" class="asiento-item asiento-ocupado" disabled>05</button>
                    <button type="button" class="asiento-item asiento-ocupado" disabled>06</button>
                    <div class="bus-pasillo"></div>
                    <button type="button" class="asiento-item asiento-libre" data-id="7" data-numero="07">07</button>
                    <button type="button" class="asiento-item asiento-libre" data-id="8" data-numero="08">08</button>

                    <button type="button" class="asiento-item asiento-libre" data-id="9" data-numero="09">09</button>
                    <button type="button" class="asiento-item asiento-libre" data-id="10" data-numero="10">10</button>
                    <div class="bus-pasillo"></div>
                    <button type="button" class="asiento-item asiento-libre" data-id="11" data-numero="11">11</button>
                    <button type="button" class="asiento-item asiento-ocupado" disabled>12</button>

                    <button type="button" class="asiento-item asiento-libre" data-id="13" data-numero="13">13</button>
                    <button type="button" class="asiento-item asiento-libre" data-id="14" data-numero="14">14</button>
                    <div class="bus-pasillo"></div>
                    <button type="button" class="asiento-item asiento-libre" data-id="15" data-numero="15">15</button>
                    <button type="button" class="asiento-item asiento-libre" data-id="16" data-numero="16">16</button>
                </div>
            </div>
        </div>
    </div>
</div>