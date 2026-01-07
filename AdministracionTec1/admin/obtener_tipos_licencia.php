<?php
require '../conex.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->prepare("SELECT ID_TIPO_LIC, NOMBRE_TIPO FROM tipo_de_licencia ORDER BY NOMBRE_TIPO ASC");
    $stmt->execute();
    $tipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'tipos' => $tipos]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'msg' => $e->getMessage()]);
}
