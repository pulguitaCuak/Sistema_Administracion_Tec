<?php
include '../conex.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("
  SELECT m.ID_MAT, m.NOMBRE_MAT, m.ANIO, m.MODULOS, m.FK_DEP
  FROM curso_materia cm
  JOIN materias m ON m.ID_MAT = cm.FK_MAT
  WHERE cm.ID_CUR_MAT = ?
");
$stmt->execute([$id]);

$materia = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
  'success' => $materia ? true : false,
  'materia' => $materia
]);
