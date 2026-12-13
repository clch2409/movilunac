<div class="encabezado-pagina">
    <div>
        <h1>Dashboard</h1>
        <p class="texto-suave">Resumen general de la operación</p>
    </div>
</div>

<div class="grilla-kpi mb-lg">
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Ingresos totales</span><span class="tarjeta-kpi-valor">S/ <?= number_format((float)$resumen['ingresos'], 2) ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Ingresos de hoy</span><span class="tarjeta-kpi-valor">S/ <?= number_format((float)$resumen['ingresosHoy'], 2) ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Boletos vendidos</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['boletosVendidos'] ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Boletos anulados</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['boletosAnulados'] ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Viajes programados</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['viajesProgramados'] ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Viajes en curso</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['viajesEnCurso'] ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Clientes</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['clientes'] ?></span></div>
    <div class="tarjeta tarjeta-kpi"><span class="tarjeta-kpi-titulo">Buses disponibles</span><span class="tarjeta-kpi-valor"><?= (int)$resumen['busesDisponibles'] ?></span></div>
</div>

<div class="grilla-2">
    <div class="tarjeta"><div class="tarjeta-cabecera"><h3>Ventas por día (últimos 14 días)</h3></div>
        <div class="tarjeta-cuerpo"><div class="grafico"><canvas id="grafVentasDia"></canvas></div></div></div>
    <div class="tarjeta"><div class="tarjeta-cabecera"><h3>Rutas más vendidas</h3></div>
        <div class="tarjeta-cuerpo"><div class="grafico"><canvas id="grafRutas"></canvas></div></div></div>
    <div class="tarjeta"><div class="tarjeta-cabecera"><h3>Ventas por vendedor (S/)</h3></div>
        <div class="tarjeta-cuerpo"><div class="grafico"><canvas id="grafVendedores"></canvas></div></div></div>
    <div class="tarjeta"><div class="tarjeta-cabecera"><h3>Viajes por estado</h3></div>
        <div class="tarjeta-cuerpo"><div class="grafico"><canvas id="grafEstados"></canvas></div></div></div>
</div>

<script>
    const DATOS_DASHBOARD = <?= json_encode($datosGraficos, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>
