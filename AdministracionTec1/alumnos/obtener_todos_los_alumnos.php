<?php
header('Content-Type: application/json');

include '../conex.php'; 

try {
    //consulta para obtener todos los alumnos
    $stmt = $pdo->query("SELECT NOMBRE, APELLIDO, DNI, Fecha FROM alumnos");
    $alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //devuelve todos los alumnos como un json
    echo json_encode($alumnos);
} catch (PDOException $e) {
    //si no hay alumnos o hay algun error ala hora de obtenerlos pasa esto
    echo json_encode([
        "error" => true,
        "message" => "Error al obtener los alumnos: " . $e->getMessage()
    ]);
}
?>
