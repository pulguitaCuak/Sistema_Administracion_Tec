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
