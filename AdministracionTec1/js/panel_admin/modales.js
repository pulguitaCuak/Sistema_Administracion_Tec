// modalCrear, modalModificar, modalEditarMateria

function abrirModalCrear() {
  document.getElementById('modalCrear').style.display = 'flex';
}

function abrirModalModificar() {
  const checkboxes = document.querySelectorAll('input[name="profesor_seleccionado[]"]:checked');
  if (checkboxes.length !== 1) {
    alert("Selecciona UN solo profesor para modificar.");
    return;
  }

  const idDoc = checkboxes[0].value;

  fetch('admin/obtener_profesor.php?id=' + idDoc)
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        document.getElementById('mod_id_doc').value = data.prof.ID_DOC;
        document.getElementById('mod_nombre').value = data.prof.NOMBRE;
        document.getElementById('mod_apellido').value = data.prof.APELLIDO;
        document.getElementById('mod_dni').value = data.prof.DNI;
        document.getElementById('mod_cuil').value = data.prof.CUIL;
        document.getElementById('mod_fecha_nac').value = data.prof.FECHA_NAC;
        document.getElementById('mod_sexo').value = data.prof.SEXO;
        document.getElementById('mod_estado').value = data.prof.FK_est;

        document.getElementById('modalModificar').style.display = 'flex';
      } else {
        alert("No se pudo obtener el profesor.");
      }
    });
}

function cerrarModal(id) {
  document.getElementById(id).style.display = 'none';
}

function abrirModalEditarMateria(id_cur_mat) {
  fetch('admin/obtener_materia_modificar.php?id=' + id_cur_mat)
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        mostrarToast("❌ No se pudo obtener la materia", "crimson");
        return;
      }

      const mat = data.materia;

      document.getElementById('edit_id_mat').value = mat.ID_MAT;
      document.getElementById('edit_nombre').value = mat.NOMBRE_MAT;
      document.getElementById('edit_anio').value = mat.ANIO;
      document.getElementById('edit_modulos').value = mat.MODULOS;
      document.getElementById('edit_fk_dep').value = mat.FK_DEP;

      document.getElementById('modalEditarMateria').style.display = 'flex';
    });
}

function abrirModalLicencia(idDoc, idMat) {
  const selectTipo = document.getElementById('lic_tipo');
  const modal = document.getElementById('modalLicencia');

  // Setear valores ocultos
  document.getElementById('lic_id_doc').value = idDoc;
  document.getElementById('lic_id_mat').value = idMat;

  // Mostrar mensaje de carga mientras fetch responde
  selectTipo.innerHTML = '<option value="">Cargando...</option>';

  fetch('admin/obtener_tipos_licencia.php')
    .then(res => {
      if (!res.ok) throw new Error("Error en la respuesta de la API");
      return res.json();
    })
    .then(data => {
      if (data.success && Array.isArray(data.tipos)) {
        selectTipo.innerHTML = '<option value="">Seleccione tipo de licencia</option>';
        data.tipos.forEach(tipo => {
          const option = document.createElement('option');
          option.value = tipo.ID_TIPO_LIC;
          option.textContent = tipo.NOMBRE_TIPO;
          selectTipo.appendChild(option);
        });
      } else {
        selectTipo.innerHTML = '<option value="">Error al cargar tipos</option>';
        console.error(data.msg || 'Formato de datos inesperado');
      }
    })
    .catch(err => {
      selectTipo.innerHTML = '<option value="">Error de conexión</option>';
      console.error(err);
    });

  // Finalmente mostramos el modal
  modal.style.display = 'flex';
}


function abrirModalOpcionesSwap(idDocNuevo, idCurMat) {
  document.getElementById('swap_id_doc').value = idDocNuevo;
  document.getElementById('swap_id_mat').value = idCurMat;

  document.getElementById('modalOpcionesSwap').style.display = 'flex';
}
function confirmarReemplazo() {
  const idDoc = document.getElementById('swap_id_doc').value;
  const idMat = document.getElementById('swap_id_mat').value;

  fetch('admin/swap_docente.php', {
    method: 'POST',
    body: JSON.stringify({
      id_doc_nuevo: idDoc,
      id_cur_mat: idMat,
      estado: 1, // Titular (podés hacerlo dinámico)
      accion: 'reemplazar'
    }),
    headers: {
      'Content-Type': 'application/json'
    }
  })
    .then(r => r.json())
    .then(res => {
      cerrarModal('modalOpcionesSwap');
      mostrarToast(res.msg || 'Reemplazo exitoso');
    });
}
