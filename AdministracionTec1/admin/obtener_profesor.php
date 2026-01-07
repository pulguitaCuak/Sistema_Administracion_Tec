<?php
include '../conex.php';

$id = $_GET['id'] ?? null;

if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM docente WHERE ID_DOC = ?");
  $stmt->execute([$id]);
  $prof = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($prof) {
    echo json_encode([
      "success" => true,
      "prof" => $prof
    ]);
  } else {
    echo json_encode(["success" => false]);
  }
} else {
  echo json_encode(["success" => false]);
}
?>
