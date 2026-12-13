document.addEventListener("DOMContentLoaded", function () {
  if (typeof Chart === "undefined" || typeof DATOS_DASHBOARD === "undefined") {
    document.querySelectorAll(".grafico").forEach(function (g) {
      g.textContent = "No se pudo cargar la librería de gráficos (requiere conexión a internet).";
    });
    return;
  }

  const css = getComputedStyle(document.documentElement);
  const primario = css.getPropertyValue("--color-primario").trim();
  const secundario = css.getPropertyValue("--color-secundario").trim();
  const acento = css.getPropertyValue("--color-acento-suave").trim();
  const oscuro = css.getPropertyValue("--color-fondo-oscuro").trim();
  const exito = css.getPropertyValue("--color-exito").trim();
  const error = css.getPropertyValue("--color-error").trim();
  const adv = css.getPropertyValue("--color-advertencia").trim();

  Chart.defaults.font.family = css.getPropertyValue("--fuente-principal");
  Chart.defaults.color = oscuro;
  Chart.defaults.maintainAspectRatio = false; // se adapta al alto del contenedor (móvil / tablet)

  const d = DATOS_DASHBOARD;

  new Chart(document.getElementById("grafVentasDia"), {
    type: "line",
    data: {
      labels: d.ventasPorDia.map((x) => x.dia.slice(5).split("-").reverse().join("/")),
      datasets: [{ label: "Boletos", data: d.ventasPorDia.map((x) => +x.boletos), borderColor: primario, backgroundColor: acento, fill: true, tension: 0.25 }],
    },
    options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } },
  });

  new Chart(document.getElementById("grafRutas"), {
    type: "bar",
    data: { labels: d.rutasTop.map((x) => x.ruta), datasets: [{ label: "Boletos", data: d.rutasTop.map((x) => +x.boletos), backgroundColor: secundario }] },
    options: { indexAxis: "y", scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } },
  });

  new Chart(document.getElementById("grafVendedores"), {
    type: "bar",
    data: { labels: d.ventasPorVendedor.map((x) => x.vendedor), datasets: [{ label: "S/", data: d.ventasPorVendedor.map((x) => +x.monto), backgroundColor: primario }] },
    options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } },
  });

  const colores = { programado: primario, en_curso: adv, finalizado: exito, cancelado: error };
  new Chart(document.getElementById("grafEstados"), {
    type: "doughnut",
    data: {
      labels: d.viajesPorEstado.map((x) => x.estado.replace("_", " ")),
      datasets: [{ data: d.viajesPorEstado.map((x) => +x.total), backgroundColor: d.viajesPorEstado.map((x) => colores[x.estado] || secundario) }],
    },
    options: { plugins: { legend: { position: "bottom" } } },
  });
});
