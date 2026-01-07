<?php
require 'conex.php';

// ✅ Validar parámetro recibido
if (!isset($_GET['id'])) {
    die("No se especificó el curso.");
}

$cursoId = $_GET['id'];

// ✅ Día actual
$diasMap = [
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miércoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sábado'
];
$diaHoy = $diasMap[date('N')] ?? 'Lunes';

// ✅ Info del curso
$stmtCurso = $pdo->prepare("
    SELECT 
        c.ID_CUR,
        c.ANIO,
        c.SECCION,
        e.NOMBRE_ESP,
        ci.NOMBRE_CICLO
    FROM curso c
    LEFT JOIN especialidad e ON c.FK_ESP = e.ID_ESP
    LEFT JOIN ciclo ci ON c.FK_CICLO = ci.ID_CICLO
    WHERE c.ID_CUR = ?
");
$stmtCurso->execute([$cursoId]);
$curso = $stmtCurso->fetch(PDO::FETCH_ASSOC);

if (!$curso) {
    die("Curso no encontrado.");
}

// ✅ Materias, docente y horario de hoy
$stmtMaterias = $pdo->prepare("
    SELECT 
        m.NOMBRE_MAT,
        CONCAT(d.APELLIDO, ', ', d.NOMBRE) AS DOCENTE,
        MIN(modu.HORA_INICIO) AS HORA_INICIO,
        MAX(modu.HORA_FIN) AS HORA_FIN
    FROM curso_materia cm
    INNER JOIN materias m ON cm.FK_MAT = m.ID_MAT
    LEFT JOIN curso_materia_docente cmd ON cmd.FK_CUR_mat = cm.ID_CUR_MAT AND cmd.activo = 1
    LEFT JOIN docente d ON d.ID_DOC = cmd.FK_doc
    LEFT JOIN materia_modulo mm ON mm.FK_CUR_MAT = cm.ID_CUR_MAT AND mm.ESTADO = 'Activo'
    LEFT JOIN dias_semana ds ON mm.FK_DIA = ds.ID_DIA
    LEFT JOIN modulo modu ON mm.FK_MOD = modu.ID_MOD
    WHERE cm.FK_CUR = ?
      AND ds.NOMBRE_DIA = ?
      AND cm.activo = 1
    GROUP BY m.ID_MAT, d.ID_DOC
    ORDER BY HORA_INICIO
");
$stmtMaterias->execute([$cursoId, $diaHoy]);
$materias = $stmtMaterias->fetchAll(PDO::FETCH_ASSOC);

// ✅ Alumnos del curso
$stmtAlumnos = $pdo->prepare("
    SELECT DISTINCT a.APELLIDO, a.NOMBRE, a.DNI
    FROM alumnos a
    WHERE a.ID_ALUM IN (
        SELECT DISTINCT al.ID_ALUM
        FROM alumnos al
        INNER JOIN alumno_curso_materia acm ON acm.FK_CUR_mat IN (
            SELECT ID_CUR_MAT FROM curso_materia WHERE FK_CUR = ?
        )
    )
    ORDER BY a.APELLIDO, a.NOMBRE
");
$stmtAlumnos->execute([$cursoId]);
$alumnos = $stmtAlumnos->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Curso</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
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

        /* Header */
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

        /* Buscador */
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

        /* Main content */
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
    <!-- Header -->
    <header>
        <img src="assets/logos/Brosss.png" alt="Logo" class="logo">
        <nav style="display:flex;align-items:center;gap:15px;">
            <a href="index.php">Inicio</a>
            <a href="asignar_modulos.php">Materias</a>
            <a href="admin.php">Profesores</a>
            <a href="#">Administración</a>
            <a href="logout.php">Cerrar Sesión</a>

            <!-- Buscador -->
            <div style="position:relative;">
                <input type="text" id="busquedaCurso" placeholder="Buscar curso..." autocomplete="off">
                <div id="resultadosBusqueda"></div>
            </div>
        </nav>
    </header>

    <!-- Main -->
    <main>
        <a href="index.php" class="btn-volver">&larr; Volver al inicio</a>

        <h2><?= htmlspecialchars($curso['ANIO'] . "° " . $curso['SECCION'] . "°") ?></h2>
        <p><strong>Especialidad:</strong> <?= htmlspecialchars($curso['NOMBRE_ESP'] ?? 'General') ?></p>
        <p><strong>Ciclo:</strong> <?= htmlspecialchars($curso['NOMBRE_CICLO'] ?? '-') ?></p>
        <p><strong>Día:</strong> <?= htmlspecialchars($diaHoy) ?></p>

        <hr>

        <h4>Materias de Hoy</h4>
        <?php if (count($materias) > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Docente</th>
                        <th>Horario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materias as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['NOMBRE_MAT']) ?></td>
                            <td><?= htmlspecialchars($m['DOCENTE'] ?? 'Sin asignar') ?></td>
                            <td><?= htmlspecialchars($m['HORA_INICIO'] ?? '-') ?> - <?= htmlspecialchars($m['HORA_FIN'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No hay materias para hoy.</div>
        <?php endif; ?>

        <hr>

        <h4>Alumnos del curso</h4>
        <?php if (count($alumnos) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>DNI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['APELLIDO']) ?></td>
                            <td><?= htmlspecialchars($a['NOMBRE']) ?></td>
                            <td><?= htmlspecialchars($a['DNI']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">No hay alumnos asignados a este curso.</div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer>
        &copy; <?= date('Y') ?> Brosss System - Todos los derechos reservados
    </footer>
</div>

<!-- Script del buscador -->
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
