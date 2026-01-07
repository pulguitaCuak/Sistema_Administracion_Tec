<?php
require_once '../conex.php';
header('Content-Type: application/json; charset=utf-8');

$idMateria = isset($_POST['idMateria']) ? intval($_POST['idMateria']) : 0;
if (!$idMateria) {
    echo json_encode([]);
    exit;
}

// Obtener curso al que pertenece la materia actual
$stmt = $pdo->prepare("
  SELECT FK_CUR
  FROM curso_materia
  WHERE ID_CUR_MAT = ?
");
$stmt->execute([$idMateria]);
$curso = $stmt->fetchColumn();

if (!$curso) {
    echo json_encode([]);
    exit;
}

// Obtener todas las materias del curso con sus módulos activos
$stmt = $pdo->prepare("
  SELECT 
    CONCAT(mm.FK_MOD, '-', mm.FK_DIA) AS par,
    m.NOMBRE_MAT AS nombre,
    cm.ID_CUR_MAT AS materia,
    IFNULL(cm.Grupo, 0) AS grupo
  FROM materia_modulo mm
  INNER JOIN curso_materia cm ON cm.ID_CUR_MAT = mm.FK_CUR_MAT
  INNER JOIN materias m ON m.ID_MAT = cm.FK_MAT
  WHERE cm.FK_CUR = ? 
    AND mm.ESTADO = 'Activo'
");
$stmt->execute([$curso]);
$ocupados = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($ocupados);
