document.addEventListener("DOMContentLoaded", function () {
  const botonesLibres = document.querySelectorAll(".asiento-libre");
  const inputAsientoId = document.getElementById("asiento_id");
  const inputAsientoNumero = document.getElementById("asiento_numero");
  const btnContinuar = document.getElementById("btn-continuar-pago");
  const textoAsiento = document.getElementById("texto-asiento-elegido");

  botonesLibres.forEach(function (boton) {
    boton.addEventListener("click", function () {
      botonesLibres.forEach(function (b) {
        b.classList.remove("asiento-seleccionado");
      });

      this.classList.add("asiento-seleccionado");
      inputAsientoId.value = this.dataset.id;

      if (inputAsientoNumero) {
        inputAsientoNumero.value = parseInt(this.dataset.numero, 10);
      }

      if (textoAsiento) {
        textoAsiento.textContent = "Asiento #" + this.dataset.numero;
      }

      btnContinuar.disabled = false;
    });
  });
});
