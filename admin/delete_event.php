<?php
require_once 'auth.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
  $stmt = $mysqli->prepare("DELETE FROM events WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
}
header('Location: dashboard.php'); exit;
