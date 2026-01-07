// Ejemplo: esta función se llama cuando haces clic en el botón "Asignar"
function asignarEstado(id_doc, id_cur_mat, estado) {

    fetch("admin/asignar_estado_materia.php", {
        method: "POST",
        body: JSON.stringify({
            id_doc: id_doc,
            id_cur_mat: id_cur_mat,
            estado: estado
        })
    })
    .then(res => res.json())
    .then(data => {

        if (!data.success) {
            mostrarAlerta("Ocurrió un error al actualizar el estado.");
            return;
        }

        if (data.action === "created") {
            mostrarAlerta("Estado asignado correctamente.");
        }

        if (data.action === "updated") {
            mostrarAlerta("Estado actualizado correctamente.");
        }

        if (data.action === "removed") {
            mostrarAlerta("Estado eliminado correctamente.");
        }

    })
    .catch(() => {
        mostrarAlerta("Error de conexión con el servidor.");
    });
}
