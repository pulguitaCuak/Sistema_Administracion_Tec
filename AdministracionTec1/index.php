<?php
session_start();
require 'conex.php';

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login/login.php");
    exit();
}

$nombreUsuario = $_SESSION['nombre_usuario'] ?? '';
$cargoUsuario = $_SESSION['cargo_usuario'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Página de Inicio</title>
  <link rel="stylesheet" href="css/adm_style.css">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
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

    /* Main */
    main.inicio {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 20px;
      background-color: #f8f8f8;
    }

    main.inicio img {
      max-width: 250px;
      margin-bottom: 20px;
    }

    main.inicio h1 {
      margin-bottom: 10px;
      font-size: 24px;
      color: #333;
    }

    main.inicio p {
      font-size: 16px;
      color: #666;
    }

    /* Footer */
    footer {
      background-color: #e3d5f8;
      color: #333;
      text-align: center;
      padding: 15px 0;
      border-top: 1px solid #d0c4f8;
      font-weight: bold;
      flex-shrink: 0;
    }

    /* Resultados buscador */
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
      max-height: 300px;
      overflow-y: auto;
    }

    .resultado-item {
      padding: 8px;
      cursor: pointer;
      border-bottom: 1px solid #eee;
    }

    .resultado-item:hover {
      background-color: #f3f3f3;
    }
  </style>
</head>

<body>
<div class="container">
  <header>
    <img src="assets/logos/Brosss.png" alt="Logo" class="logo">
    <nav style="display: flex; align-items: center; gap: 15px;">
      <a href="index.php">Inicio</a>
      <a href="asignar_modulos.php">Materias</a>
      <a href="admin.php">Profesores</a>
      <a href="profesores_hoy.php">Obtener Parte</a>
      <a href="#">Administración</a>
      <a href="logout.php">Cerrar Sesión</a>

      <!-- 🔍 Buscador -->
      <div style="position:relative;">
        <input 
          type="text" 
          id="busquedaCurso" 
          placeholder="Buscar curso, alumno o profesor..." 
          style="padding:6px 10px; border:1px solid #ccc; border-radius:6px; font-size:14px; width:200px;"
          autocomplete="off"
        >
        <div id="resultadosBusqueda"></div>
      </div>
    </nav>
  </header>

  <main class="inicio">
    <img src="assets/logos/Brosss.png" alt="Logo Central">
    <h1>Bienvenido, <?= htmlspecialchars($nombreUsuario) ?></h1>
    <p>Selecciona una opción del menú para continuar.</p>
  </main>

  <footer>
    &copy; <?= date('Y') ?> Brosss System - Todos los derechos reservados
  </footer>
</div>

<!-- 🔍 SCRIPT DEL BUSCADOR -->
<script>
    
document.addEventListener("DOMContentLoaded", () => {
  const inputBusqueda = document.getElementById("busquedaCurso");
  const resultadosDiv = document.getElementById("resultadosBusqueda");

  inputBusqueda.addEventListener("input", () => {
    const query = inputBusqueda.value.trim();
    resultadosDiv.innerHTML = "";

    if (query.length < 2) {
      resultadosDiv.style.display = "none";
      return;
    }

    // Detectar prefijo (a:, p:, c:)
    const lower = query.toLowerCase();
    let tipo = "curso";
    let termino = query;

    if (lower.startsWith("a:") || lower.startsWith("alumno:")) {
      tipo = "alumno";
      termino = query.split(":")[1]?.trim();
    } else if (lower.startsWith("p:") || lower.startsWith("profesor:") || lower.startsWith("maestro:")) {
      tipo = "profesor";
      termino = query.split(":")[1]?.trim();
    } else if (lower.startsWith("c:") || lower.startsWith("curso:")) {
      tipo = "curso";
      termino = query.split(":")[1]?.trim();
    }

    if (!termino) {
      resultadosDiv.innerHTML = `<div style='padding:8px;'>Escribe un término después de <strong>${tipo}:</strong></div>`;
      resultadosDiv.style.display = "block";
      return;
    }

    // Endpoint según tipo
    let endpoint = "";
    switch (tipo) {
      case "alumno": endpoint = "alumnos/buscar_alumno.php"; break;
      case "profesor": endpoint = "admin/buscar_profesor.php"; break;
      default: endpoint = "cursos/buscar_cursos.php"; break;
    }

    fetch(`${endpoint}?q=${encodeURIComponent(termino)}`)
      .then(res => res.text())
      .then(text => {
        let data;
        try {
          data = JSON.parse(text);
        } catch (e) {
          console.error("Respuesta inválida:", text);
          resultadosDiv.innerHTML = "<div style='padding:8px;'>Error en los datos recibidos</div>";
          resultadosDiv.style.display = "block";
          return;
        }

        resultadosDiv.innerHTML = "";

        // 🧠 Adaptación especial para buscar_alumno.php
        if (tipo === "alumno" && data.alumno) {
          const alumno = data.alumno;
          const div = document.createElement("div");
          div.classList.add("resultado-item");
          div.innerHTML = `
            <strong>${alumno.NOMBRE} ${alumno.APELLIDO}</strong><br>
            DNI: ${alumno.DNI} — ${alumno.ANIO}°${alumno.SECCION || ""}
          `;
          div.onclick = () => window.location.href = `detalle_alumno.php?id=${alumno.DNI}`;
          resultadosDiv.appendChild(div);
          resultadosDiv.style.display = "block";
          return;
        }

        // Cursos o profesores (respuestas en array)
        if (Array.isArray(data) && data.length > 0) {
          data.forEach(item => {
            const div = document.createElement("div");
            div.classList.add("resultado-item");

            if (tipo === "curso") {
              div.innerHTML = `<strong>${item.ANIO}° ${item.SECCION}</strong>`;
              div.onclick = () => window.location.href = `curso_detalle.php?id=${item.ID_CUR}`;
            } else if (tipo === "profesor") {
              div.innerHTML = `<strong>${item.APELLIDO}, ${item.NOMBRE}</strong>`;
              div.onclick = () => window.location.href = `detalle_profesor.php?id=${item.ID_DOC}`;
            }

            resultadosDiv.appendChild(div);
          });
          resultadosDiv.style.display = "block";
        } else {
          resultadosDiv.innerHTML = "<div style='padding:8px;'>Sin resultados</div>";
          resultadosDiv.style.display = "block";
        }
      })
      .catch(err => {
        console.error("Error al buscar:", err);
        resultadosDiv.innerHTML = "<div style='padding:8px;'>Error al buscar</div>";
        resultadosDiv.style.display = "block";
      });
  });

  // Ocultar resultados al hacer clic fuera
  document.addEventListener("click", e => {
    if (!resultadosDiv.contains(e.target) && e.target !== inputBusqueda) {
      resultadosDiv.style.display = "none";
    }
  });
});
</script>


</body>
</html>
