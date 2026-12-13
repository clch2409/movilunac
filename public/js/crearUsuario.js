const rolSelect = document.getElementById("rol-select");
const formGroupFecha = document.getElementById("form-grupo-fecha");
const pickerFechaContratacion = document.getElementById("fecha-contratacion");
const sedeSelect = document.getElementById("idSede");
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
  if (rolSeleccionado === roles.a || rolSeleccionado === roles.c) {
    sedeForm.classList.add("invisible");
    formGroupFecha.classList.add("invisible");
    pickerFechaContratacion.required = false;
    sedeSelect.required = false;
  } else {
    sedeForm.classList.remove("invisible");
    formGroupFecha.classList.remove("invisible");
    pickerFechaContratacion.required = true;
    sedeSelect.required = true;
  }
}
