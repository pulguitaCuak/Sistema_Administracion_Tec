<?php
require 'conex.php';

$dni = $_GET['id'] ?? null;
if (!$dni) {
    die("Alumno no especificado.");
}

// Datos del alumno
$stmt = $pdo->prepare("
    SELECT 
        a.DNI, 
        a.NOMBRE, 
        a.APELLIDO,
        c.ANIO, 
        c.SECCION, 
        e.NOMBRE_ESP
    FROM alumnos a
    LEFT JOIN alumno_curso_materia acm ON acm.ID_ALUM_CUR_MAT = a.ID_ALUM
    LEFT JOIN curso c ON acm.FK_CUR_mat = c.ID_CUR
    LEFT JOIN especialidad e ON c.FK_ESP = e.ID_ESP
    WHERE a.DNI = ?
    LIMIT 1
");
$stmt->execute([$dni]);
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$alumno) {
    die("Alumno no encontrado.");
}

// Día actual
$diasMap = [1=>'Lunes',2=>'Martes',3=>'Miércoles',4=>'Jueves',5=>'Viernes',6=>'Sábado'];
$diaHoy = $diasMap[date('N')] ?? 'Lunes';

// Materias del día actual
$stmt = $pdo->prepare("
    SELECT 
        m.NOMBRE_MAT, 
        ds.NOMBRE_DIA, 
        modu.HORA_INICIO, 
        modu.HORA_FIN, 
        CONCAT(d.APELLIDO, ', ', d.NOMBRE) AS PROFESOR,
        modu.TURNO
    FROM curso_materia cm
    INNER JOIN materias m ON cm.FK_MAT = m.ID_MAT
    LEFT JOIN curso_materia_docente cmd ON cmd.FK_CUR_mat = cm.ID_CUR_MAT AND cmd.activo = 1
    LEFT JOIN docente d ON d.ID_DOC = cmd.FK_doc
    LEFT JOIN materia_modulo mm ON mm.FK_CUR_MAT = cm.ID_CUR_MAT AND mm.ESTADO = 'Activo'
    LEFT JOIN modulo modu ON modu.ID_MOD = mm.FK_MOD
    LEFT JOIN dias_semana ds ON ds.ID_DIA = mm.FK_DIA
    WHERE cm.FK_CUR = (
        SELECT c.ID_CUR FROM curso c 
        JOIN alumno_curso_materia acm ON acm.FK_CUR_mat = c.ID_CUR 
        JOIN alumnos a ON a.ID_ALUM = acm.ID_ALUM_CUR_MAT
        WHERE a.DNI = ?
    )
    AND ds.NOMBRE_DIA = ?
    ORDER BY modu.HORA_INICIO
");
$stmt->execute([$dni, $diaHoy]);
$materiasHoy = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Todas las materias del curso
$stmt = $pdo->prepare("
    SELECT 
        m.NOMBRE_MAT,
        CONCAT(d.APELLIDO, ', ', d.NOMBRE) AS PROFESOR
    FROM curso_materia cm
    INNER JOIN materias m ON cm.FK_MAT = m.ID_MAT
    LEFT JOIN curso_materia_docente cmd ON cmd.FK_CUR_mat = cm.ID_CUR_MAT AND cmd.activo = 1
    LEFT JOIN docente d ON d.ID_DOC = cmd.FK_doc
    WHERE cm.FK_CUR = (
        SELECT c.ID_CUR FROM curso c 
        JOIN alumno_curso_materia acm ON acm.FK_CUR_mat = c.ID_CUR 
        JOIN alumnos a ON a.ID_ALUM = acm.ID_ALUM_CUR_MAT
        WHERE a.DNI = ?
    )
    ORDER BY m.NOMBRE_MAT
");
$stmt->execute([$dni]);
$materiasTodas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Alumno</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        /* --- COPIADO EXACTO DE detalle_profesor.php --- */
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f8f8;
        }
        .container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
            background-color: white;
        }
        .logo {
            height: 60px;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            transition: color 0.2s;
        }
        nav a:hover {
            color: #007bff;
        }
        #busquedaCurso {
            padding: 6px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            width: 180px;
        }
        #resultadosBusqueda {
            position: absolute;
            top: 35px;
            left: 0;
            width: 100%;
            background: white;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            z-index: 999;
            display: none;
        }
        main {
            flex: 1;
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        h2, h4 {
            color: #333;
        }
        table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .table th {
            background-color: #e3d5f8;
            color: #333;
        }
        .btn-volver {
            background-color: #673ab7;
            color: white;
            font-weight: bold;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn-volver:hover {
            background-color: #5e35b1;
        }
        footer {
            background-color: #e3d5f8;
            color: #333;
            text-align: center;
            padding: 15px 0;
            border-top: 1px solid #d0c4f8;
            font-weight: bold;
            flex-shrink: 0;
        }
    </style>
</head>
<body>
<div class="container">

    <!-- HEADER & NAVBAR -->
    <header>
        <img src="assets/logos/Brosss.png" alt="Logo" class="logo">
        <nav style="display:flex;align-items:center;gap:15px;">
            <a href="index.php">Inicio</a>
            <a href="asignar_modulos.php">Materias</a>
            <a href="admin.php">Profesores</a>
            <a href="#">Administración</a>
            <a href="logout.php">Cerrar Sesión</a>

            <div style="position:relative;">
                <input type="text" id="busquedaCurso" placeholder="Buscar curso..." autocomplete="off">
                <div id="resultadosBusqueda"></div>
            </div>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main>
        <a href="index.php" class="btn-volver">&larr; Volver al inicio</a>

        <h2><?= htmlspecialchars($alumno['APELLIDO'] . ', ' . $alumno['NOMBRE']) ?></h2>
        <p><strong>DNI:</strong> <?= htmlspecialchars($alumno['DNI']) ?></p>
        <p><strong>Curso:</strong> <?= htmlspecialchars($alumno['ANIO'] . "° " . $alumno['SECCION']) ?></p>
        <p><strong>Especialidad:</strong> <?= htmlspecialchars($alumno['NOMBRE_ESP'] ?? '-') ?></p>
        <p><strong>Día:</strong> <?= htmlspecialchars($diaHoy) ?></p>

        <hr>

        <!-- MATERIAS DE HOY -->
        <h4>Materias del Día</h4>
        <?php if ($materiasHoy): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Profesor</th>
                        <th>Horario</th>
                        <th>Turno</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materiasHoy as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['NOMBRE_MAT']) ?></td>
                            <td><?= htmlspecialchars($m['PROFESOR'] ?? 'Sin asignar') ?></td>
                            <td><?= htmlspecialchars($m['HORA_INICIO'] . ' - ' . $m['HORA_FIN']) ?></td>
                            <td><?= htmlspecialchars($m['TURNO'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No tiene materias hoy.</div>
        <?php endif; ?>

        <hr>

        <!-- TODAS LAS MATERIAS -->
        <h4>Todas las Materias del Curso</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Materia</th>
                    <th>Profesor Asignado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materiasTodas as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['NOMBRE_MAT']) ?></td>
                        <td><?= htmlspecialchars($m['PROFESOR'] ?? 'Sin asignar') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>

    <!-- FOOTER -->
    <footer>
        &copy; <?= date('Y') ?> Brosss System - Todos los derechos reservados
    </footer>
</div>

<!-- BUSCADOR -->
<script>
const inputBusqueda = document.getElementById("busquedaCurso");
const resultadosDiv = document.getElementById("resultadosBusqueda");

inputBusqueda.addEventListener("input", () => {
  const query = inputBusqueda.value.trim();
  if (query.length < 1) {
    resultadosDiv.style.display = "none";
    return;
  }

  fetch("cursos/buscar_cursos.php?q=" + encodeURIComponent(query))
    .then(res => res.json())
    .then(data => {
      resultadosDiv.innerHTML = "";
      if (data.length === 0) {
        resultadosDiv.innerHTML = "<div style='padding:8px;'>Sin resultados</div>";
      } else {
        data.forEach(curso => {
          const item = document.createElement("div");
          item.textContent = curso.ANIO + "° " + curso.SECCION;
          item.style.padding = "8px";
          item.style.cursor = "pointer";
          item.addEventListener("click", () => {
            window.location.href = "curso_detalle.php?id=" + curso.ID_CUR;
          });
          item.addEventListener("mouseenter", () => item.style.background = "#eee");
          item.addEventListener("mouseleave", () => item.style.background = "white");
          resultadosDiv.appendChild(item);
        });
      }
      resultadosDiv.style.display = "block";
    })
    .catch(() => {
      resultadosDiv.innerHTML = "<div style='padding:8px;'>Error al buscar</div>";
      resultadosDiv.style.display = "block";
    });
});

document.addEventListener("click", e => {
  if (!resultadosDiv.contains(e.target) && e.target !== inputBusqueda) {
    resultadosDiv.style.display = "none";
  }
});
</script>
</body>
</html>
