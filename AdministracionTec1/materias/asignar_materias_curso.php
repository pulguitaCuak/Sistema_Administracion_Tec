<?php
session_start();
require '../conex.php';

if(!isset($_SESSION['id_usuario'])){
    echo json_encode(['success'=>false,'msg'=>'No autorizado']);
    exit();
}

// Variables POST
$curso = $_POST['curso'] ?? null;
$materia = $_POST['materia'] ?? null;
$accion = $_POST['accion'] ?? null;
$anio = $_POST['anio'] ?? null;

// Asignar/quitar materia
if($curso && $materia && $accion){
    try{
        if($accion === 'asignar'){
            // Pone activo=1
            $stmt = $pdo->prepare("UPDATE curso_materia SET activo=1 WHERE FK_CUR=:curso AND FK_MAT=:materia");
            $stmt->execute(['curso'=>$curso,'materia'=>$materia]);
            // Si no existía, inserta
            if($stmt->rowCount()===0){
                $stmt2 = $pdo->prepare("INSERT INTO curso_materia (FK_CUR, FK_MAT, activo) VALUES (:curso, :materia, 1)");
                $stmt2->execute(['curso'=>$curso,'materia'=>$materia]);
            }
        } elseif($accion === 'quitar'){
            // Pone activo=0
            $stmt = $pdo->prepare("UPDATE curso_materia SET activo=0 WHERE FK_CUR=:curso AND FK_MAT=:materia");
            $stmt->execute(['curso'=>$curso,'materia'=>$materia]);
        }
        echo json_encode(['success'=>true]);
    } catch(Exception $e){
        echo json_encode(['success'=>false,'msg'=>$e->getMessage()]);
    }
    exit();
}

// Traer materias por curso y año
if($curso && $anio){
    $stmt = $pdo->prepare("
        SELECT m.ID_MAT, m.NOMBRE_MAT, m.modulos,
               IFNULL(cm.activo,0) as asignada
        FROM materias m
        LEFT JOIN curso_materia cm ON cm.FK_MAT=m.ID_MAT AND cm.FK_CUR=:curso
        WHERE m.anio=:anio
        ORDER BY m.NOMBRE_MAT
    ");
    $stmt->execute(['curso'=>$curso,'anio'=>$anio]);
    $materias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success'=>true,'materias'=>$materias]);
    exit();
}

echo json_encode(['success'=>false,'msg'=>'Parámetros incorrectos']);
