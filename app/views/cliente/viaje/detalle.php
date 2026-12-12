<div class="encabezado-pagina">
    <div>
        <div class="sede-titulo-bloque">
            <h1>Detalle del Boleto #<?= htmlspecialchars($boleto['codigo']) ?></h1>
            <span class="badge badge-info"><?= htmlspecialchars($boleto['estadoViaje']) ?></span>
        </div>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Información completa de tu boleto, unidad asignada y ruta trazada en mapa</p>
    </div>
    <a href="index.php?area=cliente&c=viaje&a=index" class="btn btn-borde">&larr; Volver a mis viajes</a>
</div>

<div class="grilla-detalle-sede">
    <div>
        <div class="tarjeta" style="border-top: 3px solid var(--color-primario);">
            <div class="tarjeta-cabecera">
                <h3>Información del Boleto</h3>
                <span class="badge badge-info">Asiento #<?= str_pad($boleto['numeroAsiento'], 2, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="tarjeta-cuerpo">
                <ul class="lista-detalle">
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Código de Boleto</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($boleto['codigo']) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Origen</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($boleto['sedeOrigen']) ?> (<?= htmlspecialchars($boleto['ciudadOrigen']) ?>)</span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Destino</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($boleto['sedeDestino']) ?> (<?= htmlspecialchars($boleto['ciudadDestino']) ?>)</span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Fecha y Hora de Salida</span>
                        <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($boleto['fechaSalida'])) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Llegada Estimada</span>
                        <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($boleto['fechaLlegadaEstimada'])) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Bus Asignado</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($boleto['placa']) ?> &middot; <?= htmlspecialchars($boleto['marca']) ?> <?= htmlspecialchars($boleto['modelo']) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Servicio / Asiento</span>
                        <span class="lista-detalle-valor"><?= htmlspecialchars($boleto['tipoBus']) ?> &middot; Asiento #<?= str_pad($boleto['numeroAsiento'], 2, '0', STR_PAD_LEFT) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Tarifa Pagada</span>
                        <span class="lista-detalle-valor" style="color: var(--color-primario); font-size: 1.05rem;">S/ <?= number_format($boleto['precioCobrado'], 2) ?></span>
                    </li>
                    <li class="lista-detalle-item">
                        <span class="lista-detalle-clave">Estado del Pago</span>
                        <span class="lista-detalle-valor">
                            <?php if (!empty($boleto['estadoPago'])): ?>
                                <span class="badge badge-exito"><?= htmlspecialchars($boleto['estadoPago']) ?> (<?= htmlspecialchars($boleto['metodoPago']) ?>)</span>
                            <?php else: ?>
                                <span class="badge badge-neutro">Sin registro de pago</span>
                            <?php endif; ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h3>Mapa de Ruta</h3>
            <span class="badge badge-neutro"><?= htmlspecialchars($boleto['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($boleto['ciudadDestino']) ?></span>
        </div>
        <div class="tarjeta-cuerpo">
            <div id="mapa" style="width: 100%; height: 420px; border-radius: var(--radio-md); border: 1px solid var(--color-borde); z-index: 1;"></div>
        </div>
        <div class="tarjeta-pie" style="justify-content: space-between; font-size: 0.85rem; color: var(--color-texto-suave);">
            <span>Origen: <?= htmlspecialchars($boleto['dirOrigen']) ?></span>
            <span>Destino: <?= htmlspecialchars($boleto['dirDestino']) ?></span>
        </div>
    </div>
</div>

<script>
    const DATOS_RUTA = <?= json_encode([
        'origen' => [
            'nombre' => $boleto['sedeOrigen'],
            'ciudad' => $boleto['ciudadOrigen'],
            'direccion' => $boleto['dirOrigen'],
            'lat' => (float)$boleto['latOrigen'],
            'lng' => (float)$boleto['lngOrigen']
        ],
        'destino' => [
            'nombre' => $boleto['sedeDestino'],
            'ciudad' => $boleto['ciudadDestino'],
            'direccion' => $boleto['dirDestino'],
            'lat' => (float)$boleto['latDestino'],
            'lng' => (float)$boleto['lngDestino']
        ]
    ]) ?>;
</script>