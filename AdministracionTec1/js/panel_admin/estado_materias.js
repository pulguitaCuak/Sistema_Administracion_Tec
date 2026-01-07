document.addEventListener('click', function (e) {
  if (e.target.classList.contains('estado-btn')) {
    const container = e.target.closest('.estado-buttons');
    const buttons = container.querySelectorAll('.estado-btn');
    const estado = parseInt(e.target.getAttribute('data-estado'));
    const matID = parseInt(container.getAttribute('data-id'));

    if (!profesorSeleccionado) {
      alert('Selecciona un único profesor antes de asignar.');
      return;
    }

    fetch('admin/asignar_estado_materia.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id_doc: parseInt(profesorSeleccionado), id_cur_mat: matID, estado: estado })
    })
      .then(res => res.json())
      .then(data => {
        if (!data.success) {
          mostrarToast("❌ Error al actualizar asignación", "crimson");
          return;
        }

        buttons.forEach(btn => btn.classList.remove('selected'));

        if (data.action === 'created' || data.action === 'updated') {
          e.target.classList.add('selected');
          const estadoNombre = { 1: "Titular", 3: "Licencia" }[estado] || "Estado";
          mostrarToast(`✅ Materia asignada como ${estadoNombre}`, "#044040");
        }

        if (data.action === 'removed') {
          mostrarToast("❌ Materia desasignada", "#8C1F28");
        }

        const checkbox = document.querySelector(`input[type="checkbox"][value="${matID}"]`);
        if (checkbox) {
          checkbox.checked = data.action !== 'removed';
        }
      });
  }
});
