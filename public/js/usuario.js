const rolSelect = document.getElementById("rol-select");
const sedeForm = document.getElementById("form-group-sede");
const roles = {
  a: "admin",
  v: "vendedor",
  c: "cliente",
};

let rolSeleccionado = rolSelect.value;

verificarSeleccionRol();

rolSelect.addEventListener("change", (evento) => {
  rolSeleccionado = evento.target.value;
  verificarSeleccionRol();
});

function verificarSeleccionRol() {
  if (
    (rolSeleccionado === roles.a || rolSeleccionado === roles.c) &&
    !sedeForm.classList.contains("invisible")
  ) {
    sedeForm.classList.add("invisible");
  } else {
    sedeForm.classList.remove("invisible");
  }
}
