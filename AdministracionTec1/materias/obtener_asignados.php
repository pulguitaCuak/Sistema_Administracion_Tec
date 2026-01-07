<?php
require_once '../conex.php';

$idMateria = $_POST['idMateria'] ?? 0;
if (!$idMateria) {
  echo json_encode([]);
  exit;
}

$stmt = $pdo->prepare("
  SELECT CONCAT(FK_MOD, '-', FK_DIA) AS par
  FROM materia_modulo
  WHERE FK_CUR_MAT = ? AND ESTADO = 'Activo'
");
$stmt->execute([$idMateria]);
$result = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($result);
?>
