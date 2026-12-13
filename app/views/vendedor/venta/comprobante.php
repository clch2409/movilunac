<div class="encabezado-pagina no-imprimir">
    <div>
        <h1>Comprobante de Venta</h1>
        <p class="texto-suave">Entregue o imprima este comprobante al pasajero</p>
    </div>
    <div class="tabla-acciones">
        <button type="button" class="btn btn-primario" onclick="window.print()">Imprimir</button>
        <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-exito">Nueva venta</a>
        <a href="index.php?area=vendedor&c=venta&a=historial" class="btn btn-borde">Mis ventas</a>
    </div>
</div>

<div class="tarjeta comprobante">
    <div class="tarjeta-cabecera">
        <h3>MovilUnac &middot; Boleto <?= htmlspecialchars($c['codigo']) ?></h3>
        <span class="badge badge-<?= $c['estadoBoleto'] === 'vendido' ? 'exito' : 'error' ?>"><?= htmlspecialchars(ucfirst($c['estadoBoleto'])) ?></span>
    </div>
    <div class="tarjeta-cuerpo">
        <ul class="lista-detalle">
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Pasajero</span>
                <span class="lista-detalle-valor"><?= htmlspecialchars($c['clienteNombres'] . ' ' . $c['clienteApPaterno'] . ' ' . ($c['clienteApMaterno'] ?? '')) ?> (DNI <?= htmlspecialchars($c['clienteDni']) ?>)</span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Origen</span>
                <span class="lista-detalle-valor"><?= htmlspecialchars($c['sedeOrigen']) ?> (<?= htmlspecialchars($c['ciudadOrigen']) ?>)</span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Destino</span>
                <span class="lista-detalle-valor"><?= htmlspecialchars($c['sedeDestino']) ?> (<?= htmlspecialchars($c['ciudadDestino']) ?>)</span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Salida</span>
                <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($c['fechaSalida'])) ?></span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Llegada estimada</span>
                <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($c['fechaLlegadaEstimada'])) ?></span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Bus / Asiento</span>
                <span class="lista-detalle-valor"><?= htmlspecialchars($c['placa']) ?> (<?= htmlspecialchars(ucfirst($c['tipoBus'])) ?>) &middot; Asiento #<?= str_pad((string)(int)$c['numeroAsiento'], 2, '0', STR_PAD_LEFT) ?></span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Pago</span>
                <span class="lista-detalle-valor"><?= htmlspecialchars(ucfirst($c['metodo'] ?? '—')) ?><?= !empty($c['referencia']) ? ' · Ref. ' . htmlspecialchars($c['referencia']) : '' ?> (<?= htmlspecialchars($c['estadoPago'] ?? '—') ?>)</span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Total</span>
                <span class="lista-detalle-valor" style="font-size:1.2rem;">S/ <?= number_format((float)$c['precio'], 2) ?></span></li>
            <li class="lista-detalle-item"><span class="lista-detalle-clave">Vendido por</span>
                <span class="lista-detalle-valor"><?= htmlspecialchars($c['vendedorNombres'] . ' ' . $c['vendedorApPaterno']) ?> &middot; <?= date('d/m/Y h:i A', strtotime($c['fechaVenta'])) ?></span></li>
        </ul>
    </div>
    <div class="tarjeta-pie"><small>Presente este código y su documento de identidad al abordar.</small></div>
</div>
