<?php
include '../conex.php';

if (!isset($_GET['curso'])) {
    echo json_encode([]);
    exit;
}

$curso = $_GET['curso']; // los formatos que espera vienen corte 5 5 o 5°5°

// aca vemos si hacen match 
if (preg_match('/^(\d+)°(\d+)°$/', $curso, $matches)) {
    $anio = $matches[1];
    $seccion = $matches[2];

    $stmt = $pdo->prepare("
        SELECT DISTINCT cmd.FK_doc
        FROM curso_materia cm
        JOIN curso c ON c.ID_CUR = cm.FK_CUR
        JOIN curso_materia_docente cmd ON cmd.FK_CUR_mat = cm.ID_CUR_MAT
        WHERE c.ANIO = ? AND c.SECCION = ?
    ");
    $stmt->execute([$anio, $seccion]);
    $resultados = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode(array_map('intval', $resultados));
    exit;
}

echo json_encode([]); 
