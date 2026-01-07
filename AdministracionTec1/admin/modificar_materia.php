<?php
include '../conex.php';

$id = $_POST['id_mat'];
$nombre = $_POST['nombre'];
$anio = $_POST['anio'];
$modulos = $_POST['modulos'];
$fk_dep = $_POST['fk_dep'];

$stmt = $pdo->prepare("UPDATE materias SET NOMBRE_MAT=?, ANIO=?, MODULOS=?, FK_DEP=? WHERE ID_MAT=?");
$success = $stmt->execute([$nombre, $anio, $modulos, $fk_dep, $id]);

header("Location: ../admin.php"); 
