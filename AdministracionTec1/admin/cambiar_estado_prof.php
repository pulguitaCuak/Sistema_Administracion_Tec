<?php
include '../conex.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'] ?? null;
  $accion = $_POST['accion'] ?? '';
  if ($id && in_array($accion, ['alta', 'baja'])) {
    $nuevoEstado = ($accion === 'alta') ? 1 : 2; 
    $stmt = $pdo->prepare("UPDATE docente SET FK_est = ? WHERE ID_DOC = ?");
    $stmt->execute([$nuevoEstado, $id]);

    echo "Profesor actualizado a " . strtoupper($accion);
  } else {
    echo "Datos inválidos";
  }
} else {
  echo "Acceso denegado";
}
