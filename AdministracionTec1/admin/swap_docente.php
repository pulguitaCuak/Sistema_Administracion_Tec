<?php
include '../conex.php';

$data = json_decode(file_get_contents('php://input'), true);

$idDocNuevo = intval($data['id_doc_nuevo']);
$idCurMat = intval($data['id_cur_mat']);
$estadoNuevo = intval($data['estado']);
$accion = $data['accion'];

$stmt = $pdo->prepare("SELECT ID_cur_mat_doc, FK_doc FROM curso_materia_docente WHERE FK_CUR_mat = ? AND FK_SIT IN (1,2)");
$stmt->execute([$idCurMat]);
$asignacionActual = $stmt->fetch(PDO::FETCH_ASSOC);

if ($asignacionActual) {
    $idAsignacion = $asignacionActual['ID_cur_mat_doc'];
    $idDocActual = $asignacionActual['FK_doc'];

    if ($accion === 'suplente') {
        $fechaInicio = $data['fecha_inicio'] ?? null;
        $fechaFin = $data['fecha_fin'] ?? null;
        $motivo = $data['motivo'] ?? '';

        if (!$fechaInicio) {
            echo json_encode(['success' => false, 'msg' => 'Falta fecha de inicio']);
            exit;
        }

        $pdo->beginTransaction();

        $upd = $pdo->prepare("UPDATE curso_materia_docente SET FK_SIT = 3, Fecha_sit = ? WHERE ID_cur_mat_doc = ?");
        $upd->execute([$fechaInicio, $idAsignacion]);

        $ins = $pdo->prepare("INSERT INTO curso_materia_docente (FK_doc, FK_CUR_mat, FK_SIT, Fecha) VALUES (?, ?, ?, NOW())");
        $ins->execute([$idDocNuevo, $idCurMat, 3]);

        $pdo->commit();
        echo json_encode(['success' => true, 'msg' => 'Suplente asignado y anterior en licencia']);
        exit;
    }

    if ($accion === 'reemplazar') {
        $pdo->beginTransaction();

        $del = $pdo->prepare("DELETE FROM curso_materia_docente WHERE ID_cur_mat_doc = ?");
        $del->execute([$idAsignacion]);

        $ins = $pdo->prepare("INSERT INTO curso_materia_docente (FK_doc, FK_CUR_mat, FK_SIT, Fecha) VALUES (?, ?, ?, NOW())");
        $ins->execute([$idDocNuevo, $idCurMat, $estadoNuevo]);

        $pdo->commit();
        echo json_encode(['success' => true, 'msg' => 'Profesor reemplazado']);
        exit;
    }

    echo json_encode(['success' => false, 'msg' => 'Acción desconocida']);
    exit;
}

$ins = $pdo->prepare("INSERT INTO curso_materia_docente (FK_doc, FK_CUR_mat, FK_SIT, Fecha) VALUES (?, ?, ?, NOW())");
$success = $ins->execute([$idDocNuevo, $idCurMat, $estadoNuevo]);

echo json_encode(['success' => $success, 'msg' => 'Asignación realizada']);
