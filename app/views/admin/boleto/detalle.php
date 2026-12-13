<div class="encabezado-pagina">
    <div>
        <h1>Boleto <?= htmlspecialchars($c['codigo']) ?></h1>
        <p class="texto-suave">Detalle de la venta y su pago</p>
    </div>
    <a href="index.php?area=admin&c=boleto&a=index" class="btn btn-borde">&larr; Volver</a>
</div>

<div class="grilla-detalle-sede">
    <div class="tarjeta" style="border-top:3px solid var(--color-primario);">
        <div class="tarjeta-cabecera"><h3>Boleto</h3>
            <span class="badge badge-<?= $c['estadoBoleto'] === 'vendido' ? 'exito' : 'error' ?>"><?= htmlspecialchars($c['estadoBoleto']) ?></span></div>
        <div class="tarjeta-cuerpo">
            <ul class="lista-detalle">
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Pasajero</span><span class="lista-detalle-valor"><?= htmlspecialchars($c['clienteNombres'] . ' ' . $c['clienteApPaterno'] . ' ' . ($c['clienteApMaterno'] ?? '')) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">DNI / Correo</span><span class="lista-detalle-valor"><?= htmlspecialchars($c['clienteDni']) ?> &middot; <?= htmlspecialchars($c['clienteEmail']) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Ruta</span><span class="lista-detalle-valor"><?= htmlspecialchars($c['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($c['ciudadDestino']) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Salida</span><span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($c['fechaSalida'])) ?> (<?= htmlspecialchars($c['estadoViaje']) ?>)</span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Bus / Asiento</span><span class="lista-detalle-valor"><?= htmlspecialchars($c['placa']) ?> &middot; #<?= (int)$c['numeroAsiento'] ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Vendedor</span><span class="lista-detalle-valor"><?= htmlspecialchars($c['vendedorNombres'] . ' ' . $c['vendedorApPaterno']) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Fecha de venta</span><span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($c['fechaVenta'])) ?></span></li>
            </ul>
        </div>
    </div>
    <div class="tarjeta">
        <div class="tarjeta-cabecera"><h3>Pago</h3>
            <span class="badge badge-<?= ($c['estadoPago'] ?? '') === 'pagado' ? 'exito' : 'error' ?>"><?= htmlspecialchars($c['estadoPago'] ?? 'sin pago') ?></span></div>
        <div class="tarjeta-cuerpo">
            <ul class="lista-detalle">
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Método</span><span class="lista-detalle-valor"><?= htmlspecialchars(ucfirst($c['metodo'] ?? '—')) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Referencia</span><span class="lista-detalle-valor"><?= htmlspecialchars($c['referencia'] ?? '—') ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Monto</span><span class="lista-detalle-valor">S/ <?= number_format((float)($c['monto'] ?? $c['precio']), 2) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Fecha de pago</span><span class="lista-detalle-valor"><?= !empty($c['fechaPago']) ? date('d/m/Y h:i A', strtotime($c['fechaPago'])) : '—' ?></span></li>
            </ul>
        </div>
        <?php if ($c['estadoBoleto'] === 'vendido'): ?>
        <div class="tarjeta-pie">
            <form action="index.php?area=admin&c=boleto&a=anular&id=<?= (int)$c['idBoleto'] ?>" method="POST" onsubmit="return confirm('¿Anular este boleto? Se liberará el asiento y el pago quedará anulado.')">
                <button type="submit" class="btn btn-peligro">Anular boleto</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
