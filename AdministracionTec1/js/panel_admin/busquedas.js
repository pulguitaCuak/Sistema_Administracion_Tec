function normalizarTexto(texto) {
  return texto
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^\w\s]/g, '');
}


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

// ---------------------------
// BÚSQUEDA DE PROFESORES
// ---------------------------
document.getElementById('busquedaProfesores').addEventListener('input', function () {
  const filtro = normalizarTexto(this.value);
  const profesores = document.querySelectorAll('#listaProfesores li');

  // Detectar si se trata de un curso tipo "3°1", "3 1", "3-1", etc.
  function extraerCursoFlexible(texto) {
    const regexFlexible = /(\d+)[°\s\-\/\.]+(\d+)/;
    const match = texto.match(regexFlexible);
    if (match) {
      return {
        anio: match[1],
        seccion: match[2]
      };
    }
    return null;
  }

  const cursoDetectado = extraerCursoFlexible(filtro);

  if (cursoDetectado) {
    const cursoFormato = `${cursoDetectado.anio}°${cursoDetectado.seccion}°`;
    mostrarToastCurso(`Filtrando por curso ${cursoFormato}`);

    fetch('admin/buscar_profesores_por_curso.php?curso=' + encodeURIComponent(cursoFormato))
      .then(res => res.json())
      .then(profesoresFiltrados => {
        profesores.forEach(li => {
          const id = li.querySelector('input[type="checkbox"]').value;
          li.style.display = profesoresFiltrados.includes(parseInt(id)) ? '' : 'none';
        });
      });
  } else {
    ocultarToastCurso();
    profesores.forEach(li => {
      const texto = normalizarTexto(li.textContent);
      li.style.display = texto.includes(filtro) ? '' : 'none';
    });
  }

  // Si está vacío, mostrar todos
  if (filtro.trim() === '') {
    ocultarToastCurso();
    profesores.forEach(li => li.style.display = '');
  }
});

// ---------------------------
// BÚSQUEDA DE MATERIAS
// ---------------------------
document.getElementById('busquedaMaterias').addEventListener('input', function () {
  const filtro = normalizarTexto(this.value);
  const materias = document.querySelectorAll('#listaMaterias li');

  materias.forEach(li => {
    const texto = normalizarTexto(li.textContent);
    li.style.display = texto.includes(filtro) ? '' : 'none';
  });
});

// ---------------------------
// FILTRO POR DEPARTAMENTO
// ---------------------------
function toggleFiltroDepartamento() {
  const filtro = document.getElementById("dropdownDepartamento");
  filtro.style.display = (filtro.style.display === "none" || filtro.style.display === "") ? "block" : "none";
}

document.getElementById("selectDepartamento").addEventListener("change", function () {
  const deptoID = this.value;

  if (deptoID === "") {
    // Mostrar todos
    document.querySelectorAll('#listaProfesores li').forEach(li => li.style.display = '');
    return;
  }

  fetch('admin/buscar_profesores_por_departamento.php?id_dep=' + encodeURIComponent(deptoID))
    .then(res => res.json())
    .then(idsPermitidos => {
      document.querySelectorAll('#listaProfesores li').forEach(li => {
        const id = li.querySelector('input[name="profesor_seleccionado[]"]').value;
        li.style.display = idsPermitidos.includes(parseInt(id)) ? '' : 'none';
      });
    });
});
