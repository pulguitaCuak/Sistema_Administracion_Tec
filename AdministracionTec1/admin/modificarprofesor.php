<?php
include '../conex.php';

$id         = $_POST['id_doc'] ?? null;
$nombre     = $_POST['nombre'] ?? '';
$apellido   = $_POST['apellido'] ?? '';
$dni        = $_POST['dni'] ?? '';
$cuil       = $_POST['cuil'] ?? '';
$fecha_nac  = $_POST['fecha_nac'] ?? '';
$sexo       = $_POST['sexo'] ?? null;
$estado     = $_POST['estado'] ?? null;

if ($id && $nombre && $apellido && $dni && $cuil && $fecha_nac && $sexo && $estado) {

  $checkSexo = $pdo->prepare("SELECT ID_SEXO FROM sexo WHERE ID_SEXO = ?");
  $checkSexo->execute([$sexo]);

  $checkEstado = $pdo->prepare("SELECT ID_est FROM estado WHERE ID_est = ?");
  $checkEstado->execute([$estado]);

  if ($checkSexo->rowCount() > 0 && $checkEstado->rowCount() > 0) {
    $stmt = $pdo->prepare("UPDATE docente SET NOMBRE = ?, APELLIDO = ?, DNI = ?, CUIL = ?, FECHA_NAC = ?, SEXO = ?, FK_est = ? WHERE ID_DOC = ?");
    $stmt->execute([$nombre, $apellido, $dni, $cuil, $fecha_nac, $sexo, $estado, $id]);

    header("Location: panel.php?modificado=1");
    exit;
  } else {
    echo "Estado o sexo inválido.";
  }

} else {
  echo "Faltan campos obligatorios.";
}
?>
