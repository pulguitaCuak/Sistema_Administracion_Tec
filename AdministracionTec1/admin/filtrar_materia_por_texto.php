<?php
include '../conex.php';

$nombre = isset($_GET['nombre']) ? trim($_GET['nombre']) : '';

$stmt = $pdo->prepare("
  SELECT DISTINCT d.ID_DOC
  FROM curso_materia cm
  JOIN materias m ON m.ID_MAT = cm.FK_MAT
  JOIN curso_materia_docente cmd ON cmd.FK_CUR_mat = cm.ID_CUR_MAT
  JOIN docente d ON d.ID_DOC = cmd.FK_doc
  WHERE m.NOMBRE_MAT LIKE CONCAT('%', ?, '%')
");
$stmt->execute([$nombre]);

$ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo json_encode(array_map('intval', $ids));
