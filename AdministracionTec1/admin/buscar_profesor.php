<?php
require '../conex.php';
header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');
if ($q === '') {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT ID_DOC, NOMBRE, APELLIDO
    FROM docente
    WHERE NOMBRE LIKE ? OR APELLIDO LIKE ?
    LIMIT 10
");
$stmt->execute(["%$q%", "%$q%"]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
