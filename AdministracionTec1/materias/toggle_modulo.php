<?php
require_once '../conex.php';

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);

    $fkMat = $data['fkMat'] ?? null;
    $fkDia = $data['fkDia'] ?? null;
    $fkModulo = $data['fkModulo'] ?? null;
    $fkCicloLec = $data['fkCicloLec'] ?? null;

    if (!$fkMat || !$fkDia || !$fkModulo || !$fkCicloLec) {
        throw new Exception('Datos incompletos');
    }

    // Verificar si ya existe
    $check = $pdo->prepare("SELECT ID_ASIG FROM asignacion_materia_modulo 
                            WHERE FK_MAT = ? AND FK_DIA = ? AND FK_MODULO = ? AND FK_CIC_LEC = ?");
    $check->execute([$fkMat, $fkDia, $fkModulo, $fkCicloLec]);
    $existe = $check->fetch(PDO::FETCH_ASSOC);

    if ($existe) {
        // Si existe, eliminar
        $del = $pdo->prepare("DELETE FROM asignacion_materia_modulo 
                              WHERE ID_ASIG = ?");
        $del->execute([$existe['ID_ASIG']]);
        $accion = 'removed';
    } else {
        // Si no existe, insertar
        $insert = $pdo->prepare("INSERT INTO asignacion_materia_modulo 
            (FK_MAT, FK_DIA, FK_MODULO, FK_CIC_LEC, ESTADO)
            VALUES (?, ?, ?, ?, 'Activo')");
        $insert->execute([$fkMat, $fkDia, $fkModulo, $fkCicloLec]);
        $accion = 'added';
    }

    echo json_encode(['status' => 'success', 'action' => $accion]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
