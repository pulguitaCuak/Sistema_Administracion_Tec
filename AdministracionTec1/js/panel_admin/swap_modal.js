function abrirModalAsignarSuplente(idDocNuevo, idCurMat) {
  document.getElementById('suplente_id_doc').value = idDocNuevo;
  document.getElementById('suplente_id_mat').value = idCurMat;
  document.getElementById('modalAsignarSuplente').style.display = 'block';
}

document.getElementById('formAsignarSuplente').addEventListener('submit', function (e) {
  e.preventDefault();
  const formData = new FormData(this);
  const data = Object.fromEntries(formData.entries());

  fetch('admin/swap_docente.php', {
    method: 'POST',
    body: JSON.stringify({
      ...data,
      estado: 3,
      accion: 'suplente'
    }),
    headers: {
      'Content-Type': 'application/json'
    }
  })
    .then(r => r.json())
    .then(res => {
      cerrarModal('modalAsignarSuplente');
      mostrarToast(res.msg);
    });
});

function verificarAsignacion(idDocente, idMateria) {
  fetch('admin/verificar_asignacion.php', {
    method: 'POST',
    body: JSON.stringify({
      id_doc: idDocente,
      id_cur_mat: idMateria
    }),
    headers: {
      'Content-Type': 'application/json'
    }
  })
  .then(r => r.json())
  .then(res => {
    if (res.ya_asignado) {
      document.getElementById('swap_id_doc').value = idDocente;
      document.getElementById('swap_id_mat').value = idMateria;
      document.getElementById('modalOpcionesSwap').style.display = 'block';
    } else {
      fetch('admin/swap_docente.php', {
        method: 'POST',
        body: JSON.stringify({
          id_doc_nuevo: idDocente,
          id_cur_mat: idMateria,
          estado: 1,
          accion: 'reemplazar'
        }),
        headers: {
          'Content-Type': 'application/json'
        }
      })
      .then(r => r.json())
      .then(res => {
        mostrarToast(res.msg);
        cargarMateriasParaProfesor(idDocente);
      });
    }
  });
}

function confirmarReemplazo() {
  const idDocente = document.getElementById('swap_id_doc').value;
  const idMateria = document.getElementById('swap_id_mat').value;

  fetch('admin/swap_docente.php', {
    method: 'POST',
    body: JSON.stringify({
      id_doc_nuevo: idDocente,
      id_cur_mat: idMateria,
      estado: 1,
      accion: 'reemplazar'
    }),
    headers: {
      'Content-Type': 'application/json'
    }
  })
  .then(r => r.json())
  .then(res => {
    cerrarModal('modalOpcionesSwap');
    mostrarToast(res.msg);
    cargarMateriasParaProfesor(idDocente);
  });
}
