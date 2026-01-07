<?php
include 'conex.php';
$stmtProf = $pdo->prepare("SELECT ID_DOC, NOMBRE, APELLIDO FROM docente ORDER BY ID_DOC ASC");
$stmtProf->execute();
$profesores = $stmtProf->fetchAll(PDO::FETCH_ASSOC);

$stmtMat = $pdo->prepare("
  SELECT 
    cm.ID_CUR_MAT, 
    m.NOMBRE_MAT, 
    cm.FK_CUR,
    IFNULL(cm.Grupo, 0) AS Grupo,
    CONCAT(c.ANIO, '°', c.SECCION, '°') AS curso
  FROM curso_materia cm
  JOIN materias m ON m.ID_MAT = cm.FK_MAT
  JOIN curso c ON c.ID_CUR = cm.FK_CUR
  ORDER BY m.NOMBRE_MAT ASC
");

$stmtMat->execute();
$materias = $stmtMat->fetchAll(PDO::FETCH_ASSOC);

$stmtEst = $pdo->prepare("SELECT ID_est, Tipo FROM estado ORDER BY ID_est ASC");
$stmtEst->execute();
$estados = $stmtEst->fetchAll(PDO::FETCH_ASSOC);
?> 

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel Profesores</title>
  <link rel="stylesheet" href="css/adm_style.css" />
</head>

<body>
  <div class="container">
    <header>
      <img src="assets/logos/Brosss.png" alt="Logo" class="logo" />
      <nav>
        <a href="index.php">Inicio</a>
        <a href="asignar_modulos.php">Materias</a>
        <a href="logout.php">Cerrar Sesion</a>
      </nav>
    </header>

    <main>
      <div class="profesores">
      <h3 style="display: flex; justify-content: space-between; align-items: center;">
  <span>Profesores</span>
  <button onclick="toggleFiltroDepartamento()" title="Más filtros" style="font-size: 20px; background: none; border: none; cursor: pointer;">⋮</button>
</h3>

<div id="dropdownDepartamento" style="display: none; background: white; border: 1px solid #ccc; padding: 10px; z-index: 1000; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); max-width: 500px; margin-bottom: 8px;">
  <label for="selectDepartamento"><strong>Eliga el Filtrado</strong></label>
  <select id="selectDepartamento" style="width: 100%; padding: 6px; margin-top: 5px;">
    <option value="">Todos los Departamentos</option>
    <?php
      $stmtDeptos = $pdo->prepare("SELECT ID_DEP, NOMBRE_DEP FROM departamento ORDER BY NOMBRE_DEP ASC");
      $stmtDeptos->execute();
      foreach ($stmtDeptos->fetchAll(PDO::FETCH_ASSOC) as $dep):
    ?>
      <option value="<?= $dep['ID_DEP'] ?>"><?= htmlspecialchars($dep['NOMBRE_DEP']) ?></option>
    <?php endforeach; ?>
  </select>
</div>

<input type="text" id="busquedaProfesores" placeholder="Buscar profesor..." style="width: 100%; padding: 8px; margin-bottom: 10px;" />

        <ul id="listaProfesores">
          <!--- se cargan los profesores con lo q hay en la tabla docente ----->
          <?php foreach ($profesores as $prof): ?>
            <li>
              <label style="display:flex; align-items:center; gap:10px;">
                <input type="checkbox" name="profesor_seleccionado[]" value="<?= $prof['ID_DOC'] ?>">
                <button type="button" onclick="mostrarDatosProfesor(<?= $prof['ID_DOC'] ?>)" style="background:none; border:none; padding:0; margin:0; cursor:pointer;">
                  ⭐
                </button>

                <?= htmlspecialchars($prof['NOMBRE'] . ' ' . $prof['APELLIDO']) ?>
              </label>

              <small>ID: <?= $prof['ID_DOC'] ?> | Materias: (por implementar)</small>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="materias">

        <input type="text" id="busquedaMaterias" placeholder="Buscar materia..." style="width: 100%; padding: 8px; margin-bottom: 10px;" />
        <form id="formularioMateriasFueraModal">
          <ul id="listaMaterias">
           <?php foreach ($materias as $mat): ?>

  <?php
    // Armamos el texto del grupo
    $grupoTxt = ($mat['Grupo'] == 0) ? '' : ' - Grupo ' . $mat['Grupo'];
  ?>

  <li>
    <label style="display:flex; align-items:center; gap:10px;">
      <input type="checkbox" name="materias[]" value="<?= $mat['ID_CUR_MAT'] ?>">
      📘 <?= htmlspecialchars($mat['NOMBRE_MAT'] . ' - ' . $mat['curso'] . $grupoTxt) ?>
    </label>
  </li>

<?php endforeach; ?>

          </ul>
        </form>
      </div>
    </main>

    <footer>
      <button class="footer-label" onclick="abrirModalCrear()">Crear Profesor</button>
      <button class="footer-label" onclick="abrirModalModificar()">Modificar Profesor</button>

    </footer>
  </div>

  <!-- este modal es para crear a los profesores igual lo dicen en los h2 sus funciones xd -->
  <div class="modal" id="modalCrear">
    <div class="modal-content">
      <h2>Crear Profesor</h2>
      <form method="POST" action="admin/crear_docente.php">
        <input type="text" name="nombre" placeholder="Nombre" required />
        <br><br>

        <input type="text" name="apellido" placeholder="Apellido" required />
        <br><br>

        <input type="text" name="dni" placeholder="DNI" required />
        <br><br>

        <input type="text" name="cuil" placeholder="CUIL" required />
        <br><br>

        <label for="fecha_nac">Fecha de Nacimiento:</label>
        <input type="date" name="fecha_nac" required />
        <br><br>

        <label for="sexo">Sexo:</label>
        <select name="sexo" required>
          <option value="">Seleccione...</option>
          <option value="1">Masculino</option>
          <option value="2">Femenino</option>
          <option value="3">No especificado</option>
        </select>
        <br><br>

        <label for="estado">Estado:</label>
        <select name="estado" required>
          <option value="">Seleccione estado</option>
          <?php foreach ($estados as $e): ?>
            <option value="<?= $e['ID_est'] ?>"><?= $e['Tipo'] ?></option>
          <?php endforeach; ?>
        </select>
        <br><br>

        <button type="submit">Crear</button>
        <button type="button" onclick="cerrarModal('modalCrear')">Cerrar</button>
      </form>
    </div>
  </div>


  <!-- modales del papu para modificar profesores papus-->
  <div class="modal" id="modalModificar">
    <div class="modal-content">
      <h2>Modificar Profesor</h2>
      <form method="POST" action="modificar_profesor.php" id="formModificarProfesor">
        <input type="hidden" name="id_doc" id="mod_id_doc" />

        <input type="text" name="nombre" id="mod_nombre" placeholder="Nombre" required />
        <br><br>

        <input type="text" name="apellido" id="mod_apellido" placeholder="Apellido" required />
        <br><br>

        <input type="text" name="dni" id="mod_dni" placeholder="DNI" required />
        <br><br>

        <input type="text" name="cuil" id="mod_cuil" placeholder="CUIL" required />
        <br><br>

        <label for="mod_fecha_nac">Fecha de Nacimiento:</label>
        <input type="date" name="fecha_nac" id="mod_fecha_nac" required />
        <br><br>

        <label for="mod_sexo">Sexo:</label>
        <select name="sexo" id="mod_sexo" required>
          <option value="1">Masculino</option>
          <option value="2">Femenino</option>
          <option value="3">No especificado</option>
        </select>
        <br><br>

        <label for="mod_estado">Estado:</label>
        <select name="estado" id="mod_estado" required>
          <?php foreach ($estados as $e): ?>
            <option value="<?= $e['ID_est'] ?>"><?= $e['Tipo'] ?></option>
          <?php endforeach; ?>
        </select>
        <br><br>

        <button type="submit">Guardar Cambios</button>
        <button type="button" onclick="cerrarModal('modalModificar')">Cancelar</button>
      </form>
    </div>
  </div>

  <div class="modal" id="modalInfoProfesor">
    <div class="modal-content">
      <h2>Información del Profesor</h2>
      <p><strong>Nombre:</strong> <span id="info_nombre"></span></p>
      <p><strong>Apellido:</strong> <span id="info_apellido"></span></p>
      <p><strong>DNI:</strong> <span id="info_dni"></span></p>
      <p><strong>CUIL:</strong> <span id="info_cuil"></span></p>
      <p><strong>Fecha de Nacimiento:</strong> <span id="info_fecha_nac"></span></p>
      <p><strong>Sexo:</strong> <span id="info_sexo"></span></p>
      <p><strong>Estado:</strong> <span id="info_estado"></span></p>
      <button onclick="cerrarModal('modalInfoProfesor')">Cerrar</button>
    </div>
  </div>
<div class="modal" id="modalEditarMateria">
  <div class="modal-content" style="max-width: 500px;">
    <h2>Modificar Materia</h2>
    <form id="formEditarMateria" method="POST" action="admin/modificar_materia.php">
      <input type="hidden" name="id_mat" id="edit_id_mat" />

      <label>Nombre:</label>
      <input type="text" name="nombre" id="edit_nombre" required /><br><br>

      <label>Año:</label>
      <input type="number" name="anio" id="edit_anio" required /><br><br>

      <label>Módulos:</label>
      <input type="number" name="modulos" id="edit_modulos" required /><br><br>

      <label>Departamento:</label>
      <select name="fk_dep" id="edit_fk_dep" required>
        <?php
          $stmtDep = $pdo->query("SELECT ID_DEP, NOMBRE_DEP FROM departamento ORDER BY NOMBRE_DEP ASC");
          foreach ($stmtDep->fetchAll(PDO::FETCH_ASSOC) as $dep):
        ?>
          <option value="<?= $dep['ID_DEP'] ?>"><?= htmlspecialchars($dep['NOMBRE_DEP']) ?></option>
        <?php endforeach; ?>
      </select>
      <br><br>

      <button type="submit">Guardar Cambios</button>
      <button type="button" onclick="cerrarModal('modalEditarMateria')">Cancelar</button>
    </form>
  </div>
</div>

<div class="modal" id="modalLicencia">
  <div class="modal-content" style="max-width: 500px;">
    <h2>Asignar Licencia</h2>
    <form id="formLicencia" method="POST" action="admin/asignar_licencia.php">
      <input type="hidden" name="id_doc" id="lic_id_doc" />
      <input type="hidden" name="id_cur_mat" id="lic_id_mat" />

      <label>Fecha de inicio:</label>
      <input type="date" name="fecha_inicio" required><br><br>

      <label>Fecha de fin:</label>
      <input type="date" name="fecha_fin"><br><br>

      <label>Motivo:</label>
      <textarea name="motivo" rows="3" style="width: 100%;"></textarea><br><br>

      <label>Tipo de Licencia:</label>
      <select name="tipo_licencia" id="lic_tipo" required>
        <option value="">Cargando...</option>
      </select><br><br>

      <button type="submit">Guardar Licencia</button>
      <button type="button" onclick="cerrarModal('modalLicencia')">Cancelar</button>
    </form>
  </div>
</div>


<div class="modal" id="modalAsignarSuplente">
  <div class="modal-content" style="max-width: 500px;">
    <h2>Asignar Suplente</h2>
    <form id="formAsignarSuplente">
      <input type="hidden" name="id_doc_nuevo" id="suplente_id_doc" />
      <input type="hidden" name="id_cur_mat" id="suplente_id_mat" />

      <label>Fecha Inicio:</label>
      <input type="date" name="fecha_inicio" required><br><br>

      <label>Fecha Fin (opcional):</label>
      <input type="date" name="fecha_fin"><br><br>

      <label>Motivo:</label>
      <textarea name="motivo" rows="3"></textarea><br><br>

      <button type="submit">Confirmar</button>
      <button type="button" onclick="cerrarModal('modalAsignarSuplente')">Cancelar</button>
    </form>
  </div>
</div>
<div class="modal" id="modalOpcionesSwap">
  <div class="modal-content" style="max-width: 500px;">
    <h2>La materia ya está asignada</h2>
    <p>¿Qué desea hacer?</p>

    <input type="hidden" id="swap_id_doc">
    <input type="hidden" id="swap_id_mat">

    <div style="margin-top: 20px;">
      <button onclick="abrirModalAsignarSuplente(
        document.getElementById('swap_id_doc').value,
        document.getElementById('swap_id_mat').value
      ); cerrarModal('modalOpcionesSwap')">
        Dar Licencia y Asignar como Suplente
      </button>

      <button onclick="confirmarReemplazo()" style="margin-left: 10px; background: crimson; color: white;">
        Reemplazar como Titular
      </button>

      <button onclick="cerrarModal('modalOpcionesSwap')" style="margin-left: 10px;">Cancelar</button>
    </div>
  </div>
</div>



<!-- animacion de asignado o desasignado etc -->
<div id="toast" style="
  position: fixed;
  top: 20px;
  right: 20px;
  background-color: #333;
  color: #fff;
  padding: 10px 16px;
  border-radius: 6px;
  display: none;
  z-index: 9999;
  font-size: 14px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  cursor: pointer;
  max-width: 300px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
"></div>

<div id="toastFiltroCurso" style="
  position: fixed;
  top: 60px;
  right: 20px;
  background-color: #0074d9;
  color: #fff;
  padding: 10px 16px;
  border-radius: 6px;
  display: none;
  z-index: 9999;
  font-size: 14px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  cursor: default;
  max-width: 300px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
"></div>

<div id="toast" style="..."></div>
<div id="toastFiltroCurso" style="..."></div>

<script>
  window.ESTADOS = <?= json_encode($estados) ?>;
  window.MATERIAS = <?= json_encode($materias) ?>;
</script>


<script src="js/panel_admin/modal_alerta.js"></script>
<script src="js/panel_admin/utils.js"></script>
<script src="js/panel_admin/utils.js"></script>
<script src="js/panel_admin/modales.js"></script>
<script src="js/panel_admin/profesores.js"></script>
<script src="js/panel_admin/materias.js"></script>
<script src="js/panel_admin/estado_materias.js"></script>
<script src="js/panel_admin/swap_modal.js"></script>
<script src="js/panel_admin/busquedas.js"></script>

</body>
</html>

</body>

</html>