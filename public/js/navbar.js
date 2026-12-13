// Menú hamburguesa para móviles y tablets
document.addEventListener("DOMContentLoaded", function () {
  const boton = document.getElementById("navbar-toggle");
  const menu = document.getElementById("navbar-colapsable");
  if (!boton || !menu) return;

  function alternar(abrir) {
    menu.classList.toggle("abierto", abrir);
    boton.setAttribute("aria-expanded", abrir ? "true" : "false");
    boton.setAttribute("aria-label", abrir ? "Cerrar menú" : "Abrir menú");
  }
  boton.addEventListener("click", function () {
    alternar(!menu.classList.contains("abierto"));
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") alternar(false);
  });
  window.addEventListener("resize", function () {
    if (window.innerWidth > 1100) alternar(false);
  });
});
