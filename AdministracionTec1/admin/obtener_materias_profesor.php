<?php
include '../conex.php';

$id_doc = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT FK_CUR_MAT 
    FROM docente_materia 
    WHERE FK_DOC = ?
");
$stmt->execute([$id_doc]);
$materias = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($materias);
