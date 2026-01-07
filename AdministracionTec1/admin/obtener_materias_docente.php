<?php
include '../conex.php';

if (!isset($_GET['id'])) {
  echo json_encode(['success' => false]);
  exit;
}

$idDoc = intval($_GET['id']);

$stmt = $pdo->prepare("
  SELECT 
    cm.ID_CUR_MAT,
    m.NOMBRE_MAT,
    c.ANIO,
    c.SECCION,
    CONCAT(c.ANIO, '° ', c.SECCION, '°') AS CURSO,
    cmd.FK_SIT
  FROM curso_materia_docente cmd
  JOIN curso_materia cm ON cm.ID_CUR_MAT = cmd.FK_CUR_mat
  JOIN materias m ON m.ID_MAT = cm.FK_MAT
  JOIN curso c ON c.ID_CUR = cm.FK_CUR
  WHERE cmd.FK_doc = ?
");
$stmt->execute([$idDoc]);
$materias = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
  'success' => true,
  'materias' => $materias
]);
