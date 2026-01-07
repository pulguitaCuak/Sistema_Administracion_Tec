<?php
require_once '../conex.php';

// Traemos los días y los módulos
$dias = $pdo->query("SELECT ID_DIA, NOMBRE_DIA FROM dias_semana ORDER BY ID_DIA")->fetchAll(PDO::FETCH_ASSOC);
$modulos = $pdo->query("SELECT ID_MOD, HORA_INICIO, HORA_FIN, TURNO FROM modulo ORDER BY ID_MOD")->fetchAll(PDO::FETCH_ASSOC);

// Generamos la grilla completa
$grilla = [];

foreach ($dias as $dia) {
    foreach ($modulos as $mod) {
        $grilla[] = [
            'id_modulo' => "{$mod['ID_MOD']}-{$dia['ID_DIA']}",
            'descripcion' => "{$dia['NOMBRE_DIA']}<br>{$mod['HORA_INICIO']} - {$mod['HORA_FIN']} ({$mod['TURNO']})"
        ];
    }
}

echo json_encode($grilla);
