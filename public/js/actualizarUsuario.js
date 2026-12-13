const idRol = document.getElementById("idRol").value;
const sedeForm = document.getElementById("form-group-sede");
const formGroupFecha = document.getElementById("fechaContratacion");
const sedeSelect = document.getElementById("idSede");
const pickerFechaContratacion = document.getElementById("fecha-contratacion");

if (idRol != 2) {
  sedeForm.classList.add("invisible");
  formGroupFecha.classList.add("invisible");
  sedeSelect.removeAttribute("required");
  pickerFechaContratacion.removeAttribute("required");
} else {
  sedeForm.classList.remove("invisible");
  formGroupFecha.classList.remove("invisible");
  sedeSelect.setAttribute("required", "");
  pickerFechaContratacion.setAttribute("required", "");
}
