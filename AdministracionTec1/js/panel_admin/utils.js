function normalizarTexto(texto) {
  return texto
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^\w\s]/g, '');
}

function mostrarToast(mensaje, color = "#333") {
  const toast = document.getElementById("toast");
  toast.style.backgroundColor = color;
  toast.textContent = mensaje;
  toast.style.display = "block";
  toast.onclick = () => toast.style.display = "none";
  setTimeout(() => {
    toast.style.display = "none";
  }, 3000);
}

let toastCursoInterval = null;

function mostrarToastCurso(mensajeBase) {
  const toast = document.getElementById("toastFiltroCurso");
  toast.style.display = "block";

  let puntos = "";
  toast.textContent = mensajeBase + puntos;

  clearInterval(toastCursoInterval);
  toastCursoInterval = setInterval(() => {
    puntos = puntos.length >= 3 ? "" : puntos + ".";
    toast.textContent = mensajeBase + puntos;
  }, 500);
}

function ocultarToastCurso() {
  const toast = document.getElementById("toastFiltroCurso");
  clearInterval(toastCursoInterval);
  toast.style.display = "none";
}
