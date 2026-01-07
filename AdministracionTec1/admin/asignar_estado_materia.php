<?php
include '../conex.php';

$data = json_decode(file_get_contents('php://input'), true);

$idDoc = intval($data['id_doc']);
$idCurMat = intval($data['id_cur_mat']);
$estado = intval($data['estado']);

if (!$idDoc || !$idCurMat || !$estado) {
  echo json_encode(['success' => false, 'msg' => 'Datos incompletos']);
  exit;
}

$stmt = $pdo->prepare("SELECT FK_SIT FROM curso_materia_docente WHERE FK_doc = ? AND FK_CUR_mat = ?");
$stmt->execute([$idDoc, $idCurMat]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
  if (intval($row['FK_SIT']) === $estado) {
    $del = $pdo->prepare("DELETE FROM curso_materia_docente WHERE FK_doc = ? AND FK_CUR_mat = ?");
    $success = $del->execute([$idDoc, $idCurMat]);
    echo json_encode(['success' => $success, 'action' => 'removed']);
    exit;
  } else {
    $upd = $pdo->prepare("UPDATE curso_materia_docente SET FK_SIT = ?, Fecha = NOW() WHERE FK_doc = ? AND FK_CUR_mat = ?");
    $success = $upd->execute([$estado, $idDoc, $idCurMat]);
    echo json_encode(['success' => $success, 'action' => 'updated']);
    exit;
  }
} else {
  $ins = $pdo->prepare("INSERT INTO curso_materia_docente (FK_doc, FK_CUR_mat, FK_SIT, Fecha) VALUES (?, ?, ?, NOW())");
  $success = $ins->execute([$idDoc, $idCurMat, $estado]);
  echo json_encode(['success' => $success, 'action' => 'created']);
}
