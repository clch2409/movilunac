<?php
    $e = fn($valor) => htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
    $urlAsientos = "index.php?area=vendedor&c=venta&a=asiento&id=" . (int)$viajeEncontrado['idViaje'] . "&doc=" . urlencode($documento);
?>
<div class="encabezado-pagina">
    <div>
        <h1>Pago del Boleto</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Paso 4 de 4 &middot; Verifique los datos y registre el pago</p>
    </div>
    <a href="<?= $e($urlAsientos) ?>" class="btn btn-borde">&larr; Cambiar asiento</a>
</div>

<div class="grilla-detalle-sede">
    <div class="tarjeta" style="border-top: 3px solid var(--color-primario);">
        <div class="tarjeta-cabecera">
            <h3>Resumen de la Venta</h3>
            <span class="badge badge-info">Viaje #<?= (int)$viajeEncontrado['idViaje'] ?></span>
        </div>
        <div class="tarjeta-cuerpo">
            <ul class="lista-detalle">
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Ruta</span>
                    <span class="lista-detalle-valor"><?= $e($viajeEncontrado['sedeOrigen']) ?> (<?= $e($viajeEncontrado['ciudadOrigen']) ?>) &rarr; <?= $e($viajeEncontrado['sedeDestino']) ?> (<?= $e($viajeEncontrado['ciudadDestino']) ?>)</span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Salida</span>
                    <span class="lista-detalle-valor"><?= date('d/m/Y h:i A', strtotime($viajeEncontrado['fechaSalida'])) ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Bus / Servicio</span>
                    <span class="lista-detalle-valor"><?= $e($viajeEncontrado['placaBus']) ?> / <?= $e(ucfirst($viajeEncontrado['tipoBus'])) ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Asiento</span>
                    <span class="lista-detalle-valor">#<?= str_pad((string)$asiento['numero'], 2, '0', STR_PAD_LEFT) ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">Pasajero</span>
                    <span class="lista-detalle-valor"><?= $e($cliente['nombres'] . ' ' . $cliente['apPaterno'] . ' ' . $cliente['apMaterno']) ?></span>
                </li>
                <li class="lista-detalle-item">
                    <span class="lista-detalle-clave">DNI</span>
                    <span class="lista-detalle-valor"><?= $e($cliente['dni']) ?></span>
                </li>
            </ul>
        </div>
    </div>

    <div class="tarjeta">
        <div class="tarjeta-cabecera">
            <h3>Datos del Pago</h3>
        </div>
        <form action="index.php?area=vendedor&c=venta&a=confirmar" method="POST" id="form-pago">
            <input type="hidden" name="idViaje" value="<?= (int)$viajeEncontrado['idViaje'] ?>">
            <input type="hidden" name="idAsiento" value="<?= (int)$asiento['idAsiento'] ?>">
            <input type="hidden" name="doc" value="<?= $e($documento) ?>">

            <div class="tarjeta-cuerpo">
                <div class="form-grupo">
                    <label for="metodo" class="form-etiqueta">Método de pago *</label>
                    <select name="metodo" id="metodo" class="form-control" required>
                        <?php foreach ($metodos as $metodo): ?>
                            <option value="<?= $e($metodo) ?>"><?= $e(ucfirst($metodo)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grupo">
                    <label for="monto" class="form-etiqueta">Monto (S/)</label>
                    <!-- Solo informativo: el servidor cobra siempre el precio del viaje -->
                    <input type="text" id="monto" class="form-control" value="<?= number_format((float)$viajeEncontrado['precio'], 2) ?>" readonly disabled>
                </div>

                <div class="form-grupo">
                    <label for="referencia" class="form-etiqueta">Referencia <span style="color: var(--color-texto-suave);">(opcional)</span></label>
                    <input type="text" name="referencia" id="referencia" class="form-control" maxlength="50" placeholder="N.º de operación de tarjeta o transferencia">
                </div>
            </div>

            <div class="tarjeta-pie">
                <button type="submit" id="btn-confirmar" class="btn btn-exito" style="width: 100%;">
                    Confirmar venta &middot; S/ <?= number_format((float)$viajeEncontrado['precio'], 2) ?>
                </button>
            </div>
        </form>
    </div>
</div>
