<?php
include '../conex.php';

$nombre = $_POST['nombre'] ?? '';
$apellido = $_POST['apellido'] ?? '';
$estado = $_POST['estado'] ?? null;
$dni = $_POST['dni'] ?? null;
$cuil = $_POST['cuil'] ?? null;
$fecha_nac = $_POST['fecha_nac'] ?? null;
$sexo = $_POST['sexo'] ?? null;
if ($nombre && $apellido && $estado && $dni && $cuil && $fecha_nac && $sexo) {
  $stmtVerificar = $pdo->prepare("SELECT ID_est FROM estado WHERE ID_est = ?");
  $stmtVerificar->execute([$estado]);

  if ($stmtVerificar->rowCount() > 0) {
    $stmtInsertar = $pdo->prepare("INSERT INTO docente (NOMBRE, APELLIDO, FK_est, DNI, CUIL, SEXO, FECHA_NAC) VALUES (?, ?, ?,?,?,?,?)");
    $stmtInsertar->execute([$nombre, $apellido, $estado, $dni, $cuil, $sexo, $fecha_nac]);
    header("Location: ../admin.php?success=1");
    exit;
  } else {
    echo "⚠️ Estado inválido. Verifica el valor.";
  }
} else {
  echo "❌ Datos incompletos.";
}
?>
