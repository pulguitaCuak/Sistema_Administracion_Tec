<?php
require 'conex.php';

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

// ✅ Consultar profesores con clases hoy
$stmt = $pdo->prepare("
    SELECT 
        c.ID_CUR,
        CONCAT(c.ANIO, '°', c.SECCION) AS CURSO,
        e.NOMBRE_ESP AS ESPECIALIDAD,
        m.NOMBRE_MAT AS MATERIA,
        CONCAT(d.APELLIDO, ', ', d.NOMBRE) AS PROFESOR,
        modu.HORA_INICIO,
        modu.HORA_FIN
    FROM curso_materia cm
    INNER JOIN materias m ON cm.FK_MAT = m.ID_MAT
    LEFT JOIN curso c ON cm.FK_CUR = c.ID_CUR
    LEFT JOIN especialidad e ON c.FK_ESP = e.ID_ESP
    LEFT JOIN curso_materia_docente cmd ON cmd.FK_CUR_mat = cm.ID_CUR_MAT AND cmd.activo = 1
    LEFT JOIN docente d ON d.ID_DOC = cmd.FK_doc
    LEFT JOIN materia_modulo mm ON mm.FK_CUR_MAT = cm.ID_CUR_MAT AND mm.ESTADO = 'Activo'
    LEFT JOIN dias_semana ds ON ds.ID_DIA = mm.FK_DIA
    LEFT JOIN modulo modu ON modu.ID_MOD = mm.FK_MOD
    WHERE ds.NOMBRE_DIA = ?
    AND cm.activo = 1
    ORDER BY modu.HORA_INICIO, c.ANIO, c.SECCION
");
$stmt->execute([$diaHoy]);
$profesores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Profesores del Día</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- Librerías para exportar -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f6fa;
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

        main {
            flex: 1;
            padding: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        h2 {
            color: #343a40;
            font-weight: bold;
        }

        /* === NUEVO ESTILO UNIFICADO DE TABLA === */
        .table-wrapper {
            max-height: 75vh;
            overflow: auto;
            border-radius: 10px;
            background: #fff;
            padding: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .table-panel {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-panel thead th {
            background: #343a40;
            color: #fff;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            position: sticky;
            top: 0;
            z-index: 10;
            letter-spacing: 0.3px;
        }

        .table-panel tbody td {
            border: 1px solid #e0e0e0;
            padding: 8px;
            text-align: center;
            color: #333;
        }

        .table-panel tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .table-panel tbody tr:hover {
            background: #e9f3ff;
            transition: 0.2s;
        }

        .firma-cell {
            height: 35px;
        }

        /* Botones */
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

        .btn-export {
            margin-right: 10px;
            font-weight: 600;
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
        <nav>
            <a href="index.php">Inicio</a>
            <a href="asignar_modulos.php">Materias</a>
            <a href="admin.php">Profesores</a>
            <a href="#">Administración</a>
            <a href="logout.php">Cerrar Sesión</a>
        </nav>
    </header>

    <!-- Main -->
    <main>
        <a href="index.php" class="btn-volver mb-3">&larr; Volver al inicio</a>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Profesores del día <?= htmlspecialchars($diaHoy) ?></h2>
            <div>
                <button id="btnExcel" class="btn btn-success btn-export">📊 Exportar Excel</button>
                <button id="btnPDF" class="btn btn-danger btn-export">📄 Exportar PDF</button>
            </div>
        </div>

        <?php if (count($profesores) > 0): ?>
        <div class="table-wrapper">
            <table class="table-panel" id="tablaProfesores">
                <thead>
                    <tr>
                        <th>Curso</th>
                        <th>Módulo</th>
                        <th>Materia</th>
                        <th>Profesor</th>
                        <th>Firma</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($profesores as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['CURSO'] . '° ' . ($p['ESPECIALIDAD'] ?? '')) ?></td>
                            <td><?= htmlspecialchars($p['HORA_INICIO'] . ' - ' . $p['HORA_FIN']) ?></td>
                            <td><?= htmlspecialchars($p['MATERIA']) ?></td>
                            <td><?= htmlspecialchars($p['PROFESOR'] ?? 'Sin asignar') ?></td>
                            <td class="firma-cell"></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="alert alert-info">No hay profesores con clases asignadas hoy.</div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer>
        &copy; <?= date('Y') ?> Brosss System - Todos los derechos reservados
    </footer>
</div>

<script>
document.getElementById("btnExcel").addEventListener("click", () => {
    const tabla = document.getElementById("tablaProfesores");
    const wb = XLSX.utils.table_to_book(tabla, {sheet:"Profesores"});
    XLSX.writeFile(wb, "Profesores_<?= $diaHoy ?>.xlsx");
});

document.getElementById("btnPDF").addEventListener("click", () => {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: "landscape", unit: "pt", format: "a4" });

    doc.setFontSize(18);
    doc.text("Profesores del Día: <?= $diaHoy ?>", 40, 40);

    doc.setFontSize(12);
    doc.text("Generado el: <?= date('d/m/Y') ?>", 40, 60);

    const tabla = document.querySelector("#tablaProfesores");
    html2canvas(tabla).then(canvas => {
        const imgData = canvas.toDataURL("image/png");
        const imgProps = doc.getImageProperties(imgData);
        const pdfWidth = doc.internal.pageSize.getWidth() - 80;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
        doc.addImage(imgData, "PNG", 40, 80, pdfWidth, pdfHeight);
        doc.save("Profesores_<?= $diaHoy ?>.pdf");
    });
});
</script>

</body>
</html>
