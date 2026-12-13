<div class="encabezado-pagina">
    <div>
        <h1>Confirmar y Cobrar</h1>
        <p class="texto-suave">Paso 4 de 4 &middot; Revise los datos y registre el pago del pasajero</p>
    </div>
    <a href="index.php?area=vendedor&c=venta&a=asiento&id=<?= (int)$viajeEncontrado['idViaje'] ?>&doc=<?= urlencode($clienteEncontrado['dni']) ?>" class="btn btn-borde">&larr; Cambiar asiento</a>
</div>

<div class="grilla-detalle-sede">
    <div class="tarjeta" style="border-top: 3px solid var(--color-primario);">
        <div class="tarjeta-cabecera">
            <h3>Resumen</h3>
            <span class="badge badge-info">Viaje #<?= (int)$viajeEncontrado['idViaje'] ?></span>
        </div>
        <div class="tarjeta-cuerpo">
            <ul class="lista-detalle">
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Pasajero</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars($clienteEncontrado['nombres'] . ' ' . $clienteEncontrado['apPaterno'] . ' ' . ($clienteEncontrado['apMaterno'] ?? '')) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Documento</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars($clienteEncontrado['dni']) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Ruta</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars($viajeEncontrado['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($viajeEncontrado['ciudadDestino']) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Salida</span>
                    <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($viajeEncontrado['fechaSalida'])) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Bus</span>
                    <span class="lista-detalle-valor"><?= htmlspecialchars($viajeEncontrado['placaBus']) ?> (<?= htmlspecialchars(ucfirst($viajeEncontrado['tipoBus'])) ?>)</span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Asiento</span>
                    <span class="lista-detalle-valor">#<?= str_pad((string)(int)$asientoElegido['numero'], 2, '0', STR_PAD_LEFT) ?></span></li>
                <li class="lista-detalle-item"><span class="lista-detalle-clave">Total a cobrar</span>
                    <span class="lista-detalle-valor" style="font-size:1.2rem;color:var(--color-primario);">S/ <?= number_format((float)$viajeEncontrado['precio'], 2) ?></span></li>
            </ul>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-cabecera"><h3>Método de pago</h3></div>
        <form action="index.php?area=vendedor&c=venta&a=confirmar" method="POST">
            <input type="hidden" name="viaje_id" value="<?= (int)$viajeEncontrado['idViaje'] ?>">
            <input type="hidden" name="cliente_documento" value="<?= htmlspecialchars($clienteEncontrado['dni']) ?>">
            <input type="hidden" name="asiento_id" value="<?= (int)$asientoElegido['idAsiento'] ?>">
            <div class="tarjeta-cuerpo">
                <div class="form-grupo">
                    <label for="metodo" class="form-etiqueta">Método *</label>
                    <select id="metodo" name="metodo" class="form-control" required>
                        <?php foreach ($metodos as $m): ?>
                            <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars(ucfirst($m)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grupo" id="grupo-referencia">
                    <label for="referencia" class="form-etiqueta">N.º de operación / referencia</label>
                    <input type="text" id="referencia" name="referencia" class="form-control" maxlength="50" placeholder="Solo para tarjeta o transferencia">
                    <span class="form-ayuda">Obligatorio si no es efectivo.</span>
                </div>
            </div>
            <div class="tarjeta-pie">
                <button type="submit" class="btn btn-exito" style="width:100%;">Confirmar venta</button>
            </div>
        </form>
    </div>
</div>
<script>
  (function () {
    var m = document.getElementById('metodo'), r = document.getElementById('referencia');
    function sync() { r.required = m.value !== 'efectivo'; }
    m.addEventListener('change', sync); sync();
  })();
</script>
