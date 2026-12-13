<div class="encabezado-pagina">
    <div>
        <h1>Selección o Registro de Cliente</h1>
        <p style="color: var(--color-texto-suave); margin-bottom: 0;">Paso 2 de 4 &middot; Busque un pasajero frecuente por documento o regístrelo antes de elegir asiento</p>
    </div>
    <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-borde">&larr; Volver a viajes</a>
</div>

<div class="tarjeta" style="border-top: 3px solid var(--color-primario);">
    <div class="tarjeta-cabecera">
        <h3>Viaje Seleccionado</h3>
        <span class="badge badge-info">Viaje #<?= $viajeEncontrado['idViaje'] ?></span>
    </div>
    <div class="tarjeta-cuerpo">
        <div class="grilla-4">
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Ruta</span>
                <strong><?= htmlspecialchars($viajeEncontrado['ciudadOrigen']) ?> &rarr; <?= htmlspecialchars($viajeEncontrado['ciudadDestino']) ?></strong>
            </div>
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Salida</span>
                <strong><?= date("d/m/Y h:i A", strtotime($viajeEncontrado['fechaSalida'])) ?></strong>
            </div>
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Bus / Servicio</span>
                <strong><?= htmlspecialchars($viajeEncontrado['placaBus']) ?> &middot; <?= htmlspecialchars($viajeEncontrado['tipoBus']) ?></strong>
            </div>
            <div>
                <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Tarifa por Viaje</span>
                <strong>S/ <?= number_format((float)$viajeEncontrado['precio'], 2) ?></strong>
            </div>
        </div>
    </div>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>1. Buscar Cliente Existente</h3>
    </div>
    <div class="tarjeta-cuerpo">
        <form action="index.php" method="GET" class="form-filtros" style="border: none; padding: 0; margin-bottom: 0;">
            <input type="hidden" name="area" value="vendedor">
            <input type="hidden" name="c" value="venta">
            <input type="hidden" name="a" value="documento">
            <input type="hidden" name="id" value="<?= $viajeEncontrado['idViaje'] ?>">

            <div class="form-grupo">
                <label for="buscar_doc" class="form-etiqueta">Número de Documento (DNI)</label>
                <input
                    type="text"
                    id="buscar_doc"
                    name="documento"
                    class="form-control"
                    placeholder="Ingrese el documento a buscar..."
                    maxlength="8"
                    required
                >
            </div>

            <div>
                <button type="submit" class="btn btn-primario">Buscar Cliente</button>
            </div>
        </form>
    </div>
</div>

<div class="tarjeta" style="border-left: 4px solid var(--color-exito);">
    <div class="tarjeta-cabecera">
        <h3>Cliente Encontrado</h3>
        <span class="badge badge-<?= !isset($cliente) ? 'error' : 'exito' ?>"><?= !isset($cliente) ? 'No encontrado' : 'Encontrado' ?></span>
    </div>
    <?php if (isset($cliente)): ?>
      <div class="tarjeta-cuerpo">
          <div class="grilla-4">
              <div>
                  <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Pasajero</span>
                  <strong><?= htmlspecialchars($cliente['nombres']) . ' ' . htmlspecialchars($cliente['apPaterno']) ?></strong>
              </div>
              <div>
                  <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Documento</span>
                  <strong><?= htmlspecialchars($cliente['dni']) ?></strong>
              </div>
              <div>
                  <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Correo</span>
                  <strong><?= htmlspecialchars($cliente['email']) ?></strong>
              </div>
              <div>
                  <span class="lista-detalle-clave" style="display: block; font-size: 0.8rem;">Teléfono</span>
                  <strong><?= htmlspecialchars($cliente['telefono']) ?></strong>
              </div>
          </div>
      </div>
    <?php else: ?>
      <div class="alerta alerta-advertencia" style="display: flex; align-items: center; justify-content: space-between; gap: var(--espacio-md); flex-wrap: wrap;">
          <div>
              <strong>Cliente no encontrado</strong>. Complete el formulario inferior para registrarlo y continuar con la venta.
          </div>
          <span class="badge badge-advertencia">Nuevo Registro</span>
      </div>
    <?php endif; ?>
    <?php /* En un formulario GET el query string del action se descarta: los parámetros van como campos ocultos */ ?>
    <form action="index.php" method="GET">
        <input type="hidden" name="area" value="vendedor">
        <input type="hidden" name="c" value="venta">
        <input type="hidden" name="a" value="asiento">
        <input type="hidden" name="id" value="<?= (int)$viajeEncontrado['idViaje'] ?>">
        <input type="hidden" name="doc" value="<?= htmlspecialchars($cliente['dni'] ?? '') ?>">
        
        <div class="tarjeta-pie">
            <button type="submit" class="btn btn-exito" <?= !isset($cliente) ? 'disabled' : '' ?> >Continuar a Selección de Asientos &rarr;</button>
        </div>
    </form>
</div>

<div class="tarjeta">
    <div class="tarjeta-cabecera">
        <h3>2. Registro Rápido de Nuevo Cliente</h3>
        <span class="badge badge-neutro">Si no existe en el sistema</span>
    </div>
    <form action="index.php?area=vendedor&c=venta&a=registrarCliente" method="POST">
        <input type="hidden" name="idViaje" value="<?= (int)$viajeEncontrado['idViaje'] ?>">
        <div class="tarjeta-cuerpo">
            <div class="grilla-3">
                <div class="form-grupo">
                    <label for="nombre" class="form-etiqueta">Nombres *</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control"
                        placeholder="Ej. María"
                        maxlength="80"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="apPaterno" class="form-etiqueta">Apellido Paterno *</label>
                    <input
                        type="text"
                        id="apPaterno"
                        name="apPaterno"
                        class="form-control"
                        placeholder="Ej. Torres"
                        maxlength="80"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="apMaterno" class="form-etiqueta">Apellido Materno *</label>
                    <input
                        type="text"
                        id="apMaterno"
                        name="apMaterno"
                        class="form-control"
                        placeholder="Ej. Vega"
                        maxlength="80"
                        required
                    >
                </div>
            </div>

            <div class="grilla-4">
                <div class="form-grupo">
                    <label for="documento" class="form-etiqueta">Documento (DNI) *</label>
                    <input
                        type="text"
                        id="documento"
                        name="documento"
                        class="form-control"
                        placeholder="Ej. 74125896"
                        maxlength="8" pattern="\d{8}" inputmode="numeric" title="8 dígitos"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="email" class="form-etiqueta">Correo Electrónico *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Ej. mtorres@correo.com"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="telefono" class="form-etiqueta">Teléfono *</label>
                    <input
                        type="tel"
                        id="telefono"
                        name="telefono"
                        class="form-control"
                        placeholder="Ej. 987123456"
                        maxlength="9" pattern="\d{9}" inputmode="numeric" title="9 dígitos"
                        required
                    >
                </div>

                <div class="form-grupo">
                    <label for="password" class="form-etiqueta">Contraseña de Acceso *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Mínimo 6 caracteres"
                        autocomplete="new-password"
                        required
                    >
                    <span class="form-ayuda">Mín. 6 caracteres con mayúscula, minúscula, número y uno de @$!%*?&</span>
                </div>
            </div>
        </div>

        <div class="tarjeta-pie">
            <a href="index.php?area=vendedor&c=venta&a=buscar" class="btn btn-borde">&larr; Volver a viajes</a>
            <button type="submit" class="btn btn-primario">Registrar y Elegir Asientos &rarr;</button>
        </div>
    </form>
</div>