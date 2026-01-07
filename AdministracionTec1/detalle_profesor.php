<?php
require 'conex.php';

// ✅ Validar parámetro recibido
if (!isset($_GET['id'])) {
    die("No se especificó el profesor.");
}

$profesorId = $_GET['id'];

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

// ✅ Info del profesor
$stmtProfesor = $pdo->prepare("
    SELECT 
        d.ID_DOC,
        d.NOMBRE,
        d.APELLIDO,
        d.DNI,
        d.CUIL,
        d.SEXO,
        d.FECHA_NAC,
        d.Fecha,
        e.TIPO AS ESTADO
    FROM docente d
    LEFT JOIN estado e ON d.FK_est = e.ID_EST
    WHERE d.ID_DOC = ?
");

$stmtProfesor->execute([$profesorId]);
$profesor = $stmtProfesor->fetch(PDO::FETCH_ASSOC);

if (!$profesor) {
    die("Profesor no encontrado.");
}

// ✅ Materias y cursos que dicta hoy
$stmtMaterias = $pdo->prepare("
    SELECT 
        m.NOMBRE_MAT,
        CONCAT(c.ANIO, '° ', c.SECCION) AS CURSO,
        esp.NOMBRE_ESP AS ESPECIALIDAD,
        ds.NOMBRE_DIA,
        modu.HORA_INICIO,
        modu.HORA_FIN,
        modu.TURNO
    FROM curso_materia_docente cmd
    INNER JOIN curso_materia cm ON cm.ID_CUR_MAT = cmd.FK_CUR_mat
    INNER JOIN materias m ON cm.FK_MAT = m.ID_MAT
    INNER JOIN curso c ON cm.FK_CUR = c.ID_CUR
    LEFT JOIN especialidad esp ON c.FK_ESP = esp.ID_ESP
    LEFT JOIN materia_modulo mm ON mm.FK_CUR_MAT = cm.ID_CUR_MAT AND mm.ESTADO = 'Activo'
    LEFT JOIN dias_semana ds ON mm.FK_DIA = ds.ID_DIA
    LEFT JOIN modulo modu ON mm.FK_MOD = modu.ID_MOD
    WHERE cmd.FK_doc = ?
      AND ds.NOMBRE_DIA = ?
      AND cmd.activo = 1
    ORDER BY modu.HORA_INICIO ASC
");
$stmtMaterias->execute([$profesorId, $diaHoy]);
$materias = $stmtMaterias->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Profesor</title>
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

    <main>
        <a href="index.php" class="btn-volver">&larr; Volver al inicio</a>

        <h2><?= htmlspecialchars($profesor['APELLIDO'] . ', ' . $profesor['NOMBRE']) ?></h2>
        <p><strong>DNI:</strong> <?= htmlspecialchars($profesor['DNI']) ?></p>
        <p><strong>CUIL:</strong> <?= htmlspecialchars($profesor['CUIL']) ?></p>
        <p><strong>Sexo:</strong> <?= htmlspecialchars($profesor['SEXO']) ?></p>
        <p><strong>Fecha de Nacimiento:</strong> <?= htmlspecialchars($profesor['FECHA_NAC']) ?></p>
        <p><strong>Fecha de Registro:</strong> <?= htmlspecialchars($profesor['Fecha']) ?></p>
        <p><strong>Estado:</strong> <?= htmlspecialchars($profesor['ESTADO'] ?? '-') ?></p>
        <p><strong>Día:</strong> <?= htmlspecialchars($diaHoy) ?></p>

        <hr>

        <h4>Materias y Cursos del Día</h4>
        <?php if (count($materias) > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Curso</th>
                        <th>Especialidad</th>
                        <th>Horario</th>
                        <th>Turno</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materias as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['NOMBRE_MAT']) ?></td>
                            <td><?= htmlspecialchars($m['CURSO']) ?></td>
                            <td><?= htmlspecialchars($m['ESPECIALIDAD'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($m['HORA_INICIO'] ?? '-') ?> - <?= htmlspecialchars($m['HORA_FIN'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($m['TURNO'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No tiene clases asignadas para hoy.</div>
        <?php endif; ?>
    </main>

    <footer>
        &copy; <?= date('Y') ?> Brosss System - Todos los derechos reservados
    </footer>
</div>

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
