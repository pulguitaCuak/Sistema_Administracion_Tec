<?php
require '../conex.php';

$q = $_GET['q'] ?? '';
$q = trim($q);

if ($q === '') {
    echo json_encode([]);
    exit;
}

$q = str_replace(['°', 'º'], '', $q);

$stmt = $pdo->prepare("
    SELECT ID_CUR, ANIO, SECCION
    FROM curso
    WHERE CONCAT(ANIO, ' ', SECCION) LIKE :q
       OR CONCAT(ANIO, SECCION) LIKE :q
       OR ANIO LIKE :q
       OR SECCION LIKE :q
    ORDER BY ANIO, SECCION
    LIMIT 10
");
$stmt->execute(['q' => "%$q%"]);
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($cursos);
