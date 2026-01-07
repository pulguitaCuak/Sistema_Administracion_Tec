<?php
require_once '../conex.php';

$dias = $pdo->query("SELECT ID_DIA, NOMBRE_DIA FROM dias_semana ORDER BY ID_DIA")->fetchAll(PDO::FETCH_ASSOC);
$modulos = $pdo->query("SELECT ID_MOD, HORA_INICIO, HORA_FIN, TURNO FROM modulo ORDER BY ID_MOD")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['dias' => $dias, 'modulos' => $modulos]);
?>
