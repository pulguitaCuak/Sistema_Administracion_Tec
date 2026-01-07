<?php 
require_once 'conex.php'; 
$stmtMat = $pdo->prepare("
    SELECT cm.ID_CUR_MAT, m.NOMBRE_MAT, cm.FK_CUR, m.MODULOS, IFNULL(cm.Grupo, 0) AS Grupo,
           CONCAT(c.ANIO, '°', c.SECCION, '°') AS curso
    FROM curso_materia cm
    JOIN materias m ON m.ID_MAT = cm.FK_MAT
    JOIN curso c ON c.ID_CUR = cm.FK_CUR
    ORDER BY m.NOMBRE_MAT ASC
");
$stmtMat->execute(); 
$materias = $stmtMat->fetchAll(PDO::FETCH_ASSOC); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Módulos a Materias</title>
    <link rel="stylesheet" href="css/adm_style.css">
    <style>
        main { display:flex; gap:20px; padding:12px 0; }
        .panel-left { width:34%; max-height:75vh; overflow:auto; padding-right:8px; }
        .panel-right { width:66%; overflow:auto; }
        .materia-item { cursor:pointer; padding:8px; border-bottom:1px solid #e0e0e0; }
        .materia-item:hover { background:#f5f5f5; }
        .materia-item.selected { background:#0d6efd; color:white; }
        .horario-table { width:100%; border-collapse:collapse; font-size:13px; table-layout:fixed; }
        .horario-table thead th { background:#343a40; color:white; padding:6px; text-align:center; position:sticky; top:0; z-index:5; }
        .horario-table tbody td, .horario-table thead th { border:1px solid #ddd; vertical-align:middle; }
        .hora-cell { width:160px; padding:6px; text-align:center; background:#f8f9fa; font-weight:600; }
        .mod-cell { height:36px; padding:4px; text-align:center; cursor:pointer; font-size:12px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; }
        .mod-cell.asignado { background:#28a745; color:#fff; }
        .mod-cell.no-asignado { background:#f3f3f3; color:#333; }
        .mod-cell.ocupado { background:#e74c3c; color:white; cursor:not-allowed; }
        @media (max-width:900px) {
            .hora-cell { width:110px; font-size:12px; padding:4px; }
            .mod-cell { height:30px; font-size:11px; padding:3px; }
        }

        /* 🟪 Ambos grupos */
        .ambos-grupos { background-color: #c500f9 !important; color: #fff !important; }
        /* 🟨 Otro grupo */
        .otro-grupo { background-color: #f7e84a !important; color: #000 !important; }
        /* 🔴 Mismo grupo */
        .ocupado { background-color: #ff7272 !important; color: white !important; }

        #buscador { width:100%; padding:8px; margin-bottom:10px; box-sizing:border-box; }
        .mod-alert { display: none; background: #fff3cd; border: 1px solid #ffeeba; padding: 10px; border-radius: 6px; margin-bottom: 12px; color: #856404; font-weight: 600; opacity: 0; transform: translateY(-5px); transition: opacity .35s ease, transform .35s ease; }
        .mod-alert.show { display: block; opacity: 1; transform: translateY(0); }

        footer { padding:10px 0; text-align:center; }
        .footer-label { background:#0d6efd; color:white; border:none; padding:8px 14px; border-radius:6px; cursor:pointer; }
        .footer-label:hover { background:#084298; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <img src="assets/logos/Brosss.png" alt="Logo" class="logo" />
            <nav>
                <a href="index.php">Inicio</a>
                <a href="admin.php">Profesores</a>
                <a href="#">Boletines</a>
                <a href="logout.php">Cerrar Sesion</a>
            </nav>
        </header>
        <main>
            <div class="panel-left">
                <h3>Seleccione una Materia</h3>
                <input id="buscador" placeholder="Buscar materia o curso..." autocomplete="off">
                <div id="listaMaterias">
                    <?php foreach ($materias as $mat): ?>
                        <?php 
                        $grupoTxt = "";
                        if ($mat['Grupo'] == 1) $grupoTxt = " (Grupo 1)";
                        if ($mat['Grupo'] == 2) $grupoTxt = " (Grupo 2)";
                        ?>
                        <div class="materia-item" data-id="<?= $mat['ID_CUR_MAT'] ?>" data-max-mod="<?= $mat['MODULOS'] ?>" data-grupo="<?= $mat['Grupo'] ?>">
                            <?= htmlspecialchars($mat['NOMBRE_MAT'] . ' - ' . $mat['curso'] . $grupoTxt) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="panel-right">
                <!-- ALERTA DINÁMICA DE MÓDULOS -->
                <div id="msgModulosPendientes" class="mod-alert">
                    <span id="txtModulosInfo">Cargando...</span>
                </div>
                <div style="max-height:75vh; overflow:auto; border:1px solid #e6e6e6; border-radius:6px; padding:6px; background:#fff;">
                    <table class="horario-table" id="tablaHorarios">
                        <thead id="theadDias"></thead>
                        <tbody id="tbodyHorarios"></tbody>
                    </table>
                </div>
            </div>
        </main>
                      <footer style="padding:10px 0; display:flex; justify-content:center; background:#f8f9fa; border-top:1px solid #e0e0e0;">
  <button class="footer-label" 
          style="background:#0d6efd; color:white; border:none; padding:8px 16px; border-radius:6px; cursor:pointer; font-weight:600; transition:background .3s;"
          onmouseover="this.style.background='#0b5ed7';" 
          onmouseout="this.style.background='#0d6efd';"
          onclick="location.href='panel_profesores.php'">
    Volver al Panel
  </button>
</footer>

    </div>
    <div id="toast" style="position:fixed; top:18px; right:18px; background:#333; color:#fff; padding:10px 14px; border-radius:6px; display:none; z-index:9999;"></div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function () {
    let materiaId = null;
    let dias = [], modulos = [];
    let cacheAsignados = {};
    let cacheOcupados = {};
    let maxModActual = 0;
    let asignadosActual = 0;
    let grupoActual = 0;

    function toast(msg, color = '#333') {
        $('#toast').css('background-color', color).text(msg).fadeIn(150).delay(900).fadeOut(200);
    }

    function actualizarInfoModulos(asig, total) {
        if (typeof asig !== "undefined") asignadosActual = asig;
        if (typeof total !== "undefined") maxModActual = total;
        const faltan = maxModActual - asignadosActual;
        const caja = document.getElementById("msgModulosPendientes");
        const texto = document.getElementById("txtModulosInfo");
        texto.innerHTML = `Módulos totales: <b>${maxModActual}</b> — Asignados: <b>${asignadosActual}</b> — Faltan asignar: <b>${faltan}</b>`;
        if (faltan > 0) {
            caja.style.display = "block";
            setTimeout(() => caja.classList.add("show"), 10);
        } else {
            caja.classList.remove("show");
            setTimeout(() => {
                if (!caja.classList.contains("show")) caja.style.display = "none";
            }, 350);
        }
    }

    window.addEventListener("beforeunload", function(e){
        if (asignadosActual < maxModActual && maxModActual > 0){
            e.preventDefault();
            e.returnValue = "Faltan módulos por asignar.";
            return "";
        }
    });

    $(document).on("click", "a", function(e){
        if (asignadosActual < maxModActual && maxModActual > 0){
            e.preventDefault();
            alert(`⚠ Faltan módulos por asignar (${maxModActual - asignadosActual}). No podés salir.`);
            return false;
        }
    });

    function verificarCambioMateria(){
        if (asignadosActual < maxModActual && maxModActual > 0){
            alert(`⚠ Esta materia tiene ${asignadosActual}/${maxModActual} módulos asignados.`);
            return false;
        }
        return true;
    }

    function cargarEstructuraGrilla() {
        $.getJSON('materias/obtener_grilla.php', function(data){
            dias = data.dias || [];
            modulos = data.modulos || [];
            let thead = '<tr><th class="hora-cell">Hora / Módulo</th>';
            dias.forEach(d => thead += `<th>${d.NOMBRE_DIA}</th>`);
            thead += '</tr>';
            $('#theadDias').html(thead);

            let tbody = '';
            modulos.forEach(mod => {
                tbody += '<tr>';
                tbody += `<td class="hora-cell">${mod.HORA_INICIO} - ${mod.HORA_FIN}</td>`;
                dias.forEach(d => {
                    const idPair = `${mod.ID_MOD}-${d.ID_DIA}`;
                    tbody += `<td class="mod-cell no-asignado" data-id="${idPair}" title=""></td>`;
                });
                tbody += '</tr>';
            });
            $('#tbodyHorarios').html(tbody);
        }).fail(()=> toast('Error al cargar la grilla','#e67e22'));
    }
    cargarEstructuraGrilla();

    function normalizarTexto(texto){
        texto = texto.toLowerCase().trim();
        texto = texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        return texto;
    }

    $('#buscador').on('input', function(){
        const q = normalizarTexto($(this).val());
        $('.materia-item').each(function(){
            const txt = normalizarTexto($(this).text());
            $(this).toggle(txt.includes(q));
        });
    });

    $(document).on('click', '.materia-item', function(){
        if (!verificarCambioMateria()) return;

        $('.materia-item').removeClass('selected');
        $(this).addClass('selected');

        materiaId = $(this).data('id');
        grupoActual = parseInt($(this).data("grupo")) || 0;
        const maxMod = parseInt($(this).data('max-mod')) || 0;

        $('.mod-cell').removeClass('asignado ocupado otro-grupo ambos-grupos').addClass('no-asignado');
        actualizarInfoModulos(0, maxMod);

// Cargar ocupados
$.post('materias/obtener_ocupados.php', { idMateria: materiaId }, function(res) {
    let ocupados = Array.isArray(res) ? res : JSON.parse(res || "[]");
    let mapa = {};

    // Crear mapa: par -> array de info
    ocupados.forEach(o => {
        if (!mapa[o.par]) mapa[o.par] = [];
        mapa[o.par].push({
            grupo: parseInt(o.grupo),
            materia: parseInt(o.materia),
            nombre: o.nombre || ""
        });
    });

    Object.keys(mapa).forEach(par => {
        const celdaInfo = mapa[par];
        const $celda = $(`.mod-cell[data-id='${par}']`);
        $celda.removeClass("no-asignado asignado ocupado otro-grupo ambos-grupos");

        // 1️⃣ Rojo → materia común (grupo 0) tiene máxima prioridad
        if (celdaInfo.some(c => c.grupo === 0)) {
            $celda.addClass("ocupado")
                  .attr("title", "Ocupado por materia común: " + celdaInfo.filter(c=>c.grupo===0).map(c=>c.nombre).join(", "));
            return;
        }

        // 2️⃣ Verde → materia seleccionada
        if (celdaInfo.some(c => c.materia === materiaId)) {
            $celda.addClass("asignado")
                  .attr("title", "Asignado a: " + celdaInfo.find(c => c.materia === materiaId).nombre);
            return;
        }

        // 3️⃣ Morado → ambos grupos presentes
        const gruposPresentes = celdaInfo.map(c => c.grupo).filter(g => g > 0);
        if (gruposPresentes.includes(1) && gruposPresentes.includes(2)) {
            $celda.addClass("ambos-grupos")
                  .attr("title", "Ocupado por ambos grupos: " + celdaInfo.map(c=>c.nombre).join(", "));
            return;
        }

        // 4️⃣ Amarillo → otro grupo distinto al actual
        if (grupoActual > 0 && gruposPresentes.length > 0 && !gruposPresentes.includes(grupoActual)) {
            $celda.addClass("otro-grupo")
                  .attr("title", "Ocupado por otro grupo: " + celdaInfo.map(c=>c.nombre).join(", "));
            return;
        }

        // 5️⃣ Gris → libre
        $celda.addClass("no-asignado").attr("title","");
    });

    cacheOcupados[materiaId] = ocupados;
});

        // Cargar asignados de esta materia
        $.post('materias/obtener_asignados.php',{idMateria:materiaId},function(res){
            let asignados = Array.isArray(res) ? res : JSON.parse(res || "[]");

            asignados.forEach(pair=>{
                $(`.mod-cell[data-id='${pair}']`)
                    .removeClass('no-asignado ocupado otro-grupo ambos-grupos')
                    .addClass('asignado')
                    .attr("title","Asignado a esta materia");
            });

            actualizarInfoModulos(asignados.length, maxMod);
            cacheAsignados[materiaId] = asignados;
        });
    });

    // Hover tooltip que muestra todas las materias asignadas/ocupadas en esa celda
    $(document).on('mouseenter', '.mod-cell', function(){
        const $td = $(this);
        if($td.hasClass('asignado')){
            $td.attr('title',$td.attr('title')); // ya tiene el nombre de la materia seleccionada
        } else {
            let par = $td.data('id');
            let textos = [];
            Object.values(cacheOcupados).forEach(lista => {
                lista.forEach(o=>{
                    if(o.par === par) textos.push(o.nombre);
                });
            });
            if(textos.length) $td.attr('title','Asignado a: ' + textos.join(", "));
            else $td.attr('title','');
        }
    });

    /* ========================================================== CLICK EN UNA CELDA ========================================================== */
    $(document).on('click', '.mod-cell', function(){
        if (!materiaId){
            toast('Seleccioná primero una materia','#e67e22');
            return;
        }

        const $td = $(this);
        if ($td.hasClass('ocupado')){ toast('Ese módulo está ocupado por materia común','#e67e22'); return; }
        if ($td.hasClass('otro-grupo')){ toast('Ocupado por otro grupo','#e67e22'); return; }
        if ($td.hasClass('ambos-grupos')){ toast('Ocupado por ambos grupos','#e67e22'); return; }

        const pair = $td.data('id');
        const asignado = $td.hasClass('asignado');
        let currentAsignados = $('.mod-cell.asignado').length;

        if (!asignado && currentAsignados >= maxModActual){
            toast(`Máximo permitido: ${maxModActual} módulos`,'#e67e22');
            return;
        }

        const accion = asignado ? 'quitar' : 'asignar';
        $.post('materias/actualizar_modulo.php',{idMateria:materiaId,idModulo:pair,accion},function(resp){
            if (resp.trim() === 'ok'){
                $td.toggleClass('asignado no-asignado');
                let nuevosAsignados = $('.mod-cell.asignado').length;
                actualizarInfoModulos(nuevosAsignados, maxModActual);
                toast(asignado ? 'Módulo desasignado' : 'Módulo asignado', asignado ? '#c0392b' : '#27ae60');
            } else {
                toast('Error al actualizar','#e67e22');
            }
        });
    });
});

</script>

</body>
</html>
