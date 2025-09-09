document.addEventListener("DOMContentLoaded", function () {
  const themeToggle = document.getElementById("theme-toggle");
  var temaStorange = localStorage.getItem("theme") || "light";

  cambiarTema(temaStorange);

  themeToggle.addEventListener("click", function () {
    temaStorange = temaStorange == "dark" ? "light" : "dark";
    // Guarda la preferencia del usuario en localStorage para recordar su elección
    cambiarTema(temaStorange);
    cambiarOtros(temaStorange);
  });
  function cambiarTema(userTheme) {
    // Recupera la preferencia del usuario al cargar la página
    document.documentElement.setAttribute("data-theme", userTheme);

    localStorage.setItem("theme", userTheme);
    cambiarButton(userTheme);
  }
});

function cambiarButton(tema) {
  const iconoTema = document.getElementById("icono-tema");
  if (tema === "dark") {
    iconoTema.classList.add("bi-brightness-high-fill");
    iconoTema.classList.remove("bi-moon-fill");
  } else {
    iconoTema.classList.add("bi-moon-fill");
    iconoTema.classList.remove("bi-brightness-high-fill");
  }

  localStorage.setItem("theme", tema);
}
