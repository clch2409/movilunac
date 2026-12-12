document.addEventListener("DOMContentLoaded", function () {
  const contenedorMapa = document.getElementById("mapa");
  if (!contenedorMapa || typeof DATOS_RUTA === "undefined") {
    return;
  }

  const coordOrigen = [DATOS_RUTA.origen.lat, DATOS_RUTA.origen.lng];
  const coordDestino = [DATOS_RUTA.destino.lat, DATOS_RUTA.destino.lng];

  const mapa = L.map("mapa").setView(coordOrigen, 6);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 18,
    attribution: "&copy; OpenStreetMap contributors",
  }).addTo(mapa);

  const marcadorOrigen = L.marker(coordOrigen)
    .addTo(mapa)
    .bindPopup(
      `<strong>Origen: ${DATOS_RUTA.origen.ciudad}</strong><br>` +
        `${DATOS_RUTA.origen.nombre}<br>` +
        `<small>${DATOS_RUTA.origen.direccion}</small>`,
    );

  const marcadorDestino = L.marker(coordDestino)
    .addTo(mapa)
    .bindPopup(
      `<strong>Destino: ${DATOS_RUTA.destino.ciudad}</strong><br>` +
        `${DATOS_RUTA.destino.nombre}<br>` +
        `<small>${DATOS_RUTA.destino.direccion}</small>`,
    );

  const lineaRuta = L.polyline([coordOrigen, coordDestino], {
    color: "#1d4ed8",
    weight: 4,
    opacity: 0.85,
    dashArray: "8, 8",
  }).addTo(mapa);

  const limites = L.latLngBounds([coordOrigen, coordDestino]);
  mapa.fitBounds(limites, { padding: [50, 50] });

  marcadorOrigen.openPopup();
});
