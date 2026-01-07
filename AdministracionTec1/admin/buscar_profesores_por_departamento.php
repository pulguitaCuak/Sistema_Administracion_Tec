<?php
require '../conex.php';

$id_dep = isset($_GET['id_dep']) ? (int)$_GET['id_dep'] : 0;

$stmt = $pdo->prepare("
  SELECT DISTINCT d.ID_DOC
  FROM docente d
  JOIN curso_materia_docente cmd ON d.ID_DOC = cmd.FK_doc
  JOIN curso_materia cm ON cm.ID_CUR_MAT = cmd.FK_CUR_mat
  JOIN materias m ON m.ID_MAT = cm.FK_MAT
  WHERE m.FK_DEP = ?
");
$stmt->execute([$id_dep]);

$resultado = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo json_encode(array_map('intval', $resultado));
