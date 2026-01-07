<?php
session_start();
require 'conex.php';

if(!isset($_SESSION['id_usuario'])){
    header("Location: login/login.php");
    exit();
}

// Traer cursos
$stmtCur = $pdo->prepare("SELECT ID_CUR, ANIO, SECCION FROM curso ORDER BY ANIO, SECCION");
$stmtCur->execute();
$cursos = $stmtCur->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Asignar Materias a Cursos</title>
<link rel="stylesheet" href="css/adm_style.css">
<style>
main { display: flex; flex:1; overflow:hidden; padding:20px; }
.cursos { width:30%; padding-right:20px; border-right:1px solid #ddd; background:#fff; max-height:500px; overflow-y:auto; }
.materias { flex:1; padding-left:20px; background:#f8f8f8; overflow-y:auto; max-height:500px; }
.cursos ul, .materias ul { list-style:none; padding-left:0; }
.cursos li, .materias li { padding:10px; margin-bottom:10px; border-radius:8px; background:#f0e6ff; cursor:pointer; transition:0.2s; }
.cursos li:hover, .materias li:hover { background:#e4d8ff; }
.cursos li.seleccionado, .materias li.seleccionado { background:#d0bfff; font-weight:bold; }
.search-box { margin-bottom:10px; padding:6px; border-radius:6px; border:1px solid #ccc; width:100%; }
footer { padding:15px; text-align:center; background:#f8f8f8; border-top:1px solid #ddd; }
</style>
</head>
<body>
<header>
<img src="assets/logos/Brosss.png" class="logo" alt="Logo">
<nav>
  <a href="index.php">Inicio</a>
  <a href="materias.php">Materias</a>
  <a href="#">Boletines</a>
  <a href="admin_page/index.php">Administración</a>
  <a href="logout.php">Cerrar Sesión</a>
</nav>
</header>

<main>
<div class="cursos">
  <h3>Cursos</h3>
  <input type="text" class="search-box" id="busquedaCursos" placeholder="Buscar curso...">
  <ul id="listaCursos">
    <?php foreach($cursos as $curso): ?>
      <li data-id="<?= $curso['ID_CUR'] ?>" data-anio="<?= $curso['ANIO'] ?>">
        <?= htmlspecialchars($curso['ANIO'].'° '.$curso['SECCION']) ?>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<div class="materias">
  <h3>Materias</h3>
  <input type="text" class="search-box" id="busquedaMaterias" placeholder="Buscar materia...">
  <ul id="listaMaterias"></ul>
</div>
</main>

<footer>&copy; <?= date('Y') ?> Brosss System</footer>

<script>
const listaCursos = document.getElementById('listaCursos');
const listaMaterias = document.getElementById('listaMaterias');
let cursoSeleccionado = null;

// Filtrar listas
function filtrarLista(inputId, listaId){
  const busqueda = document.getElementById(inputId).value.toLowerCase();
  Array.from(document.getElementById(listaId).children).forEach(li=>{
    li.style.display = li.textContent.toLowerCase().includes(busqueda)?'':'none';
  });
}
document.getElementById('busquedaCursos').addEventListener('input', ()=>filtrarLista('busquedaCursos','listaCursos'));
document.getElementById('busquedaMaterias').addEventListener('input', ()=>filtrarLista('busquedaMaterias','listaMaterias'));

// Click en curso
listaCursos.addEventListener('click', e=>{
  if(e.target.tagName!=='LI') return;

  Array.from(listaCursos.children).forEach(li=>li.classList.remove('seleccionado'));
  e.target.classList.add('seleccionado');

  cursoSeleccionado = e.target.dataset.id;
  const anioCurso = e.target.dataset.anio;

  // AJAX: traer materias del año correspondiente y asignadas
  fetch('materias/asignar_materias_curso.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`curso=${cursoSeleccionado}&anio=${anioCurso}`
  })
  .then(r=>r.json())
  .then(data=>{
    if(data.success){
      listaMaterias.innerHTML = '';
      const asignadasLi = [];
      const noAsignadasLi = [];
      data.materias.forEach(mat=>{
        const li = document.createElement('li');
        li.textContent = `${mat.NOMBRE_MAT} (Máx. ${mat.modulos} módulos)`;
        li.dataset.id = mat.ID_MAT;
        if(mat.asignada) li.classList.add('seleccionado');
        if(mat.asignada) asignadasLi.push(li);
        else noAsignadasLi.push(li);
      });
      // Reordenar: asignadas arriba
      asignadasLi.forEach(li=>listaMaterias.appendChild(li));
      noAsignadasLi.forEach(li=>listaMaterias.appendChild(li));
    } else alert('Error al cargar materias: '+data.msg);
  });
});

// Click en materia -> asignar/quitar
listaMaterias.addEventListener('click', e=>{
  if(e.target.tagName!=='LI' || !cursoSeleccionado) return;

  const li = e.target;
  li.classList.toggle('seleccionado');
  const idMat = li.dataset.id;
  const accion = li.classList.contains('seleccionado')?'asignar':'quitar';

  fetch('materias/asignar_materias_curso.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`curso=${cursoSeleccionado}&materia=${idMat}&accion=${accion}`
  })
  .then(r=>r.json())
  .then(data=>{
    if(!data.success){
      alert('Error al guardar: '+data.msg);
      li.classList.toggle('seleccionado'); // revertir
    }
  });
});
</script>
</body>
</html>
