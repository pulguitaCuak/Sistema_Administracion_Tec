<?php
require_once '../conex.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $q = isset($_GET['q']) ? trim($_GET['q']) : '';

    if ($q === '') {
        echo json_encode(['error' => 'Debe ingresar un valor para buscar.']);
        exit;
    }

    // Buscar alumno
    $stmt = $pdo->prepare("SELECT 
    a.ID_ALUM,
    a.NOMBRE,
    a.APELLIDO,
    a.DNI,
    c.ID_CUR,
    c.ANIO,
    c.SECCION,
    e.NOMBRE_ESP

    FROM alumnos a
    LEFT JOIN alumno_curso_materia acm ON acm.ID_ALUM_CUR_MAT = a.ID_ALUM
    LEFT JOIN curso c ON acm.FK_CUR_mat = c.ID_CUR
    LEFT JOIN especialidad e ON c.FK_ESP = e.ID_ESP
    WHERE a.DNI LIKE :busq OR a.NOMBRE LIKE :busq OR a.APELLIDO LIKE :busq
    LIMIT 1");
    $stmt->execute(['busq' => "%$q%"]);
    $alumno = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alumno) {
        echo json_encode(['error' => 'No se encontró el alumno.']);
        exit;
    }

    // Día actual (ej: Lunes, Martes, ...)
    $dias = [
        'Monday' => 'Lunes',
        'Tuesday' => 'Martes',
        'Wednesday' => 'Miércoles',
        'Thursday' => 'Jueves',
        'Friday' => 'Viernes',
        'Saturday' => 'Sábado'
    ];
    $diaActual = $dias[date('l')];

    // Buscar materias del curso del alumno con horarios de hoy
   $stmtMaterias = $pdo->prepare("
    SELECT 
        m.NOMBRE_MAT,
        d.NOMBRE_DIA,
        mh.HORA_INICIO,
        mh.HORA_FIN,
        mh.TURNO
    FROM curso_materia cm
    INNER JOIN materias m ON cm.FK_MAT = m.ID_MAT
    INNER JOIN materia_modulo mm ON mm.FK_CUR_MAT = cm.ID_CUR_MAT
    INNER JOIN dias_semana d ON mm.FK_DIA = d.ID_DIA
    INNER JOIN modulo mh ON mm.FK_MOD = mh.ID_MOD
    WHERE cm.FK_CUR = :id_curso
    AND d.NOMBRE_DIA = :dia
    AND mm.ESTADO = 'Activo'
    ORDER BY mh.HORA_INICIO ASC
");

    $stmtMaterias->execute([
        'id_curso' => $alumno['ANIO'], // suponiendo que FK_CUR coincide con curso actual
        'dia' => $diaActual
    ]);
    $materias = $stmtMaterias->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'alumno' => $alumno,
        'materias_hoy' => $materias,
        'dia' => $diaActual
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Error de base de datos: ' . $e->getMessage()]);
}
?>
