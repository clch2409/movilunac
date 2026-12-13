<div class="encabezado-pagina">
    <div>
        <h1>Bienvenido</h1>
        <p class="texto-suave">Aquí puedes ver tu próximo viaje. Los boletos se adquieren en nuestras sedes.</p>
    </div>
    <a href="index.php?area=cliente&c=viaje&a=index" class="btn btn-primario">Ver mis viajes (<?= (int)$totalViajes ?>)</a>
</div>

<?php if ($proximo): ?>
<div class="tarjeta" style="border-top:3px solid var(--color-primario);">
    <div class="tarjeta-cabecera">
        <div>
            <span class="badge badge-info">Próximo viaje</span>
            <h3><?= htmlspecialchars($proximo['ciudadOrigen']) ?> (<?= htmlspecialchars($proximo['sedeOrigen']) ?>) &rarr; <?= htmlspecialchars($proximo['ciudadDestino']) ?> (<?= htmlspecialchars($proximo['sedeDestino']) ?>)</h3>
        </div>
        <a href="index.php?area=cliente&c=viaje&a=detalle&id=<?= (int)$proximo['idBoleto'] ?>" class="btn btn-primario btn-sm">Ver detalle y mapa</a>
    </div>
    <div class="tarjeta-cuerpo">
        <div class="grilla-4">
            <div><span class="lista-detalle-clave dato-etiqueta">Salida</span><strong><?= date('d/m/Y h:i A', strtotime($proximo['fechaSalida'])) ?></strong></div>
            <div><span class="lista-detalle-clave dato-etiqueta">Llegada aprox.</span><strong><?= date('d/m/Y h:i A', strtotime($proximo['fechaLlegadaEstimada'])) ?></strong></div>
            <div><span class="lista-detalle-clave dato-etiqueta">Asiento / Bus</span><strong>#<?= (int)$proximo['numeroAsiento'] ?> &middot; <?= htmlspecialchars($proximo['placa']) ?></strong></div>
            <div><span class="lista-detalle-clave dato-etiqueta">Tarifa</span><strong>S/ <?= number_format((float)$proximo['precioCobrado'], 2) ?></strong></div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="tarjeta"><div class="tarjeta-cuerpo estado-vacio"><h3>No tienes viajes próximos</h3><p class="texto-suave">Cuando adquieras un boleto en una de nuestras sedes aparecerá aquí.</p></div></div>
<?php endif; ?>
