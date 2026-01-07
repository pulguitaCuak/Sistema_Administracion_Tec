<?php
require_once '../conex.php';

$idMateria = $_POST['idMateria'] ?? 0;
$idModuloDia = $_POST['idModulo'] ?? '';
$accion = $_POST['accion'] ?? '';

if (!$idMateria || !$idModuloDia || !$accion) {
    echo "error";
    exit;
}

list($idModulo, $idDia) = explode('-', $idModuloDia);

if ($accion === 'asignar') {
    $stmt = $pdo->prepare("
      INSERT INTO materia_modulo (FK_CUR_MAT, FK_MOD, FK_DIA, ESTADO)
      VALUES (?, ?, ?, 'Activo')
    ");
    $stmt->execute([$idMateria, $idModulo, $idDia]);
    echo "ok";

} elseif ($accion === 'quitar') {
    $stmt = $pdo->prepare("
      DELETE FROM materia_modulo
      WHERE FK_CUR_MAT = ? AND FK_MOD = ? AND FK_DIA = ?
    ");
    $stmt->execute([$idMateria, $idModulo, $idDia]);
    echo "ok";

} else {
    echo "error";
}
?>
