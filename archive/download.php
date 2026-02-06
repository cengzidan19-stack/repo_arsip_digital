<?php
session_start();
require_once __DIR__ . "/../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$id = (int)($_GET["id"] ?? 0);
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT nama_file, path_file, tipe_file FROM archives WHERE id=? AND user_id=? LIMIT 1");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
  http_response_code(404);
  echo "File tidak ditemukan.";
  exit;
}

$row = $res->fetch_assoc();
$path = __DIR__ . "/../" . $row["path_file"];
if (!file_exists($path)) {
  http_response_code(404);
  echo "File hilang dari server.";
  exit;
}

header("Content-Type: " . $row["tipe_file"]);
header('Content-Disposition: attachment; filename="' . basename($row["nama_file"]) . '"');
readfile($path);
exit;
