<?php
session_start();
require_once __DIR__ . "/../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$id = (int)($_GET["id"] ?? 0);
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT path_file FROM archives WHERE id=? AND user_id=? LIMIT 1");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 1) {
  $row = $res->fetch_assoc();
  $path = __DIR__ . "/../" . $row["path_file"];
  if (file_exists($path)) unlink($path);

  $del = $conn->prepare("DELETE FROM archives WHERE id=? AND user_id=?");
  $del->bind_param("ii", $id, $user_id);
  $del->execute();
}
header("Location: index.php");
exit;
