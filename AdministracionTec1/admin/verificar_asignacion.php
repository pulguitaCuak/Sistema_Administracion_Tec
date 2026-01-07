<?php
include '../conex.php';

$data = json_decode(file_get_contents("php://input"), true);
$idMateria = intval($data['id_cur_mat']);

$stmt = $pdo->prepare("SELECT COUNT(*) as cuenta FROM curso_materia_docente WHERE FK_CUR_mat = ? AND FK_SIT IN (1,2)");
$stmt->execute([$idMateria]);

$yaAsignado = $stmt->fetchColumn() > 0;
echo json_encode(['ya_asignado' => $yaAsignado]);
