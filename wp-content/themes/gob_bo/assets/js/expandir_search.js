const search = document.querySelector("#form-buscar");
const formBuscar = document.getElementById("form-buscar");
const input = search.querySelector("input");
formBuscar.style.display = "none";
const buscarBtn = document.querySelector("#button-buscar");
const buscarBtnElement = document.getElementById("button-buscar");
buscarBtn.addEventListener("click", () => {
  console.log("Click en Btn search");
  formBuscar.style.display = "block";
  buscarBtnElement.style.display = "none";
  input.focus();
});
