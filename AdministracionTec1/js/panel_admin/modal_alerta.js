// ====== Crear modal automáticamente ======
document.addEventListener("DOMContentLoaded", () => {
    const modalHTML = `
    <div class="modal fade" id="alertModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">Atención</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" id="alertModalMsg"></div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>`;

    document.body.insertAdjacentHTML("beforeend", modalHTML);
});

// ====== Función para mostrar alerta ======
function mostrarAlerta(msg) {
    document.getElementById("alertModalMsg").innerText = msg;
    const modal = new bootstrap.Modal(document.getElementById("alertModal"));
    modal.show();
}
