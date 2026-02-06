<?php
session_start();
require_once __DIR__ . "/../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$user_id = $_SESSION["user_id"];
$id = (int)($_GET["id"] ?? 0);
$error = "";

$stmt = $conn->prepare("SELECT * FROM archives WHERE id=? AND user_id=? LIMIT 1");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) { echo "Data tidak ditemukan."; exit; }
$row = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $kode = trim($_POST["kode_arsip"] ?? "");
  $judul = trim($_POST["judul"] ?? "");
  $kategori = trim($_POST["kategori"] ?? "");
  $deskripsi = trim($_POST["deskripsi"] ?? "");
  $tanggal = $_POST["tanggal_arsip"] ?? "";

  if ($kode==="" || $judul==="" || $kategori==="" || $tanggal==="") {
    $error = "Field wajib tidak boleh kosong.";
  } else {
    $up = $conn->prepare("UPDATE archives SET kode_arsip=?, judul=?, kategori=?, deskripsi=?, tanggal_arsip=? WHERE id=? AND user_id=?");
    $up->bind_param("sssssis", $kode, $judul, $kategori, $deskripsi, $tanggal, $id, $user_id);
    $up->execute();
    header("Location: index.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Arsip</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="card">
  <h2>Edit Arsip</h2>
  <?php if ($error) echo "<p class='error'>$error</p>"; ?>
  <form method="post">
    <label>Kode Arsip</label>
    <input type="text" name="kode_arsip" value="<?= htmlspecialchars($row["kode_arsip"]) ?>" required>

    <label>Judul</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($row["judul"]) ?>" required>

    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= htmlspecialchars($row["kategori"]) ?>" required>

    <label>Tanggal Arsip</label>
    <input type="date" name="tanggal_arsip" value="<?= htmlspecialchars($row["tanggal_arsip"]) ?>" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4"><?= htmlspecialchars($row["deskripsi"]) ?></textarea>

    <button type="submit">Update</button>
    <a class="btn" href="index.php">Kembali</a>
  </form>
</div>
</body>
</html>
