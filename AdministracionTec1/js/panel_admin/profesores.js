let profesorSeleccionado = null;

document.querySelectorAll('input[name="profesor_seleccionado[]"]').forEach(cb => {
  cb.addEventListener('change', () => {
    const seleccionados = document.querySelectorAll('input[name="profesor_seleccionado[]"]:checked');
    if (seleccionados.length === 1) {
      profesorSeleccionado = seleccionados[0].value;
      cargarMateriasParaProfesor(profesorSeleccionado);
    } else {
      profesorSeleccionado = null;
      document.getElementById('listaMaterias').innerHTML = '<li>Seleccione un único profesor para mostrar sus materias.</li>';
    }
  });
});

document.querySelectorAll('#listaProfesores li').forEach(li => {
  li.addEventListener('click', function (e) {
    if (e.target.closest('button')) return;

    const checkbox = li.querySelector('input[name="profesor_seleccionado[]"]');
    const estabaSeleccionado = checkbox.checked;

    document.querySelectorAll('#listaProfesores li').forEach(item => {
      item.querySelector('input[name="profesor_seleccionado[]"]').checked = false;
      item.classList.remove('seleccionado');
    });

    if (!estabaSeleccionado) {
      checkbox.checked = true;
      li.classList.add('seleccionado');
      profesorSeleccionado = checkbox.value;
      cargarMateriasParaProfesor(profesorSeleccionado);
    } else {
      profesorSeleccionado = null;
      document.getElementById('listaMaterias').innerHTML = '<li>Seleccione un único profesor para mostrar sus materias.</li>';
    }
  });
});

function mostrarDatosProfesor(idDoc) {
  fetch('admin/obtener_profesor.php?id=' + idDoc)
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        alert("No se pudo obtener el profesor.");
        return;
      }

      const prof = data.prof;
      const estados = window.ESTADOS;
      const sexoTexto = { 1: "Masculino", 2: "Femenino", 3: "No especificado" };

      document.getElementById('info_nombre').textContent = prof.NOMBRE;
      document.getElementById('info_apellido').textContent = prof.APELLIDO;
      document.getElementById('info_dni').textContent = prof.DNI;
      document.getElementById('info_cuil').textContent = prof.CUIL;
      document.getElementById('info_fecha_nac').textContent = prof.FECHA_NAC;
      document.getElementById('info_sexo').textContent = sexoTexto[prof.SEXO] || "Desconocido";

      const estado = estados.find(e => e.ID_est == prof.FK_est);
      document.getElementById('info_estado').textContent = estado ? estado.Tipo : "Desconocido";

      document.getElementById('modalInfoProfesor').style.display = 'flex';
    });
}
function cargarMateriasParaProfesor(idDoc) {
  fetch('admin/obtener_materias_docente.php?id=' + idDoc)
    .then(r => r.json())
    .then(data => {
      const asignadas = data.materias;
      const lista = document.getElementById('listaMaterias');
      lista.innerHTML = '';

      document.querySelectorAll('input[name="profesor_seleccionado[]"]').forEach(cb => {
        cb.checked = parseInt(cb.value) === parseInt(profesorSeleccionado);
      });

      const materiasTodas = window.MATERIAS;

      const materiasEnriquecidas = materiasTodas.map(mat => {
        const asignada = asignadas.find(a => a.ID_CUR_MAT == mat.ID_CUR_MAT);
        return {
          ...mat,
          asignada: !!asignada,
          estado: asignada ? asignada.FK_SIT : 0
        };
      });

      materiasEnriquecidas.sort((a, b) => {
        const orden = [1, 2, 3, 0];
        return orden.indexOf(a.estado) - orden.indexOf(b.estado);
      });

      materiasEnriquecidas.forEach(mat => {
        const li = document.createElement('li');
        li.style.display = 'flex';
        li.style.justifyContent = 'space-between';
        li.style.alignItems = 'center';

        li.innerHTML = `
          <div style="flex: 1;">
            <label style="display:flex; align-items:center; gap:10px;">
              <input type="checkbox" 
                     name="materias[]" 
                     value="${mat.ID_CUR_MAT}" 
                     ${mat.asignada ? 'checked' : ''} 
                     onchange="onSeleccionarMateria(${mat.ID_CUR_MAT})">
              📘 ${mat.NOMBRE_MAT} - ${mat.curso}
            </label>
          </div>
          <div class="estado-buttons" data-id="${mat.ID_CUR_MAT}" style="white-space:nowrap;">
            <button type="button" class="estado-btn ${mat.estado == 1 ? 'selected' : ''}" data-estado="1">Asignar</button>
            <input type="hidden" name="estado_materia[${mat.ID_CUR_MAT}]" value="${mat.estado || 1}">

            <button type="button"
                    class="modificar-licencia-btn"
                    onclick="abrirModalLicencia(${profesorSeleccionado}, ${mat.ID_CUR_MAT})"
                    style="margin-left: 6px;">
              ✏️ Licencia
            </button>

            <button type="button"
                    class="modificar-materia-btn"
                    onclick="abrirModalEditarMateria(${mat.ID_CUR_MAT})"
                    style="margin-left: 6px;">
              Modificar
            </button>
          </div>
        `;

        lista.appendChild(li);
      });
    });
}

// 🎯 Detectar cuando hacen clic en una materia
function onSeleccionarMateria(idMateria) {
  if (!profesorSeleccionado) {
    mostrarToast("Seleccione un profesor primero.");
    return;
  }

  verificarAsignacion(profesorSeleccionado, idMateria);

  setTimeout(() => {
    document.querySelectorAll('input[name="materias[]"]').forEach(cb => cb.checked = false);
  }, 300);
}
