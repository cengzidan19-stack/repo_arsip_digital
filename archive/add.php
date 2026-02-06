<?php
session_start();
require_once __DIR__ . "/../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$error = "";
$user_id = $_SESSION["user_id"];

function generate_kode_arsip(mysqli $conn): string {
  // ambil kode terakhir berdasarkan id terbesar
  $res = $conn->query("SELECT kode_arsip FROM archives ORDER BY id DESC LIMIT 1");
  $last = $res && $res->num_rows ? $res->fetch_assoc()["kode_arsip"] : null;

  // format yang kita pakai: ARS-000001
  $prefix = "ARS-";
  $nextNumber = 1;

  if ($last) {
    // ambil angka di belakang (kalau formatnya ARS-000001)
    if (preg_match('/(\d+)$/', $last, $m)) {
      $nextNumber = (int)$m[1] + 1;
    } else {
      // kalau format lama tidak ada angka, mulai dari 1
      $nextNumber = 1;
    }
  }

  return $prefix . str_pad((string)$nextNumber, 6, "0", STR_PAD_LEFT);
}

function safe_filename($name) {
  $name = preg_replace("/[^a-zA-Z0-9._-]/", "_", $name);
  return $name;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $kode = generate_kode_arsip($conn); // selalu generate baru saat submit
  $judul = trim($_POST["judul"] ?? "");
  $kategori = trim($_POST["kategori"] ?? "");
  $deskripsi = trim($_POST["deskripsi"] ?? "");
  $tanggal = $_POST["tanggal_arsip"] ?? "";

  if ($judul==="" || $kategori==="" || $tanggal==="") {
    $error = "Kode, Judul, Kategori, dan Tanggal wajib diisi.";
  } elseif (!isset($_FILES["file"]) || $_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
    $error = "File wajib diupload.";
  } else {
    $allowed = ["pdf","doc","docx","xls","xlsx","ppt","pptx","jpg","jpeg","png","zip"];
    $maxSize = 10 * 1024 * 1024; // 10MB

    $origName = $_FILES["file"]["name"];
    $tmp = $_FILES["file"]["tmp_name"];
    $size = (int)$_FILES["file"]["size"];
    $type = $_FILES["file"]["type"];

    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
      $error = "Tipe file tidak diizinkan. (pdf/docx/xlsx/pptx/jpg/png/zip)";
    } elseif ($size > $maxSize) {
      $error = "Ukuran file maksimal 10MB.";
    } else {
      $newName = date("YmdHis") . "_" . safe_filename($origName);
      $destRel = "uploads/" . $newName;
      $destAbs = __DIR__ . "/../" . $destRel;

      if (!is_dir(__DIR__ . "/../uploads")) {
        mkdir(__DIR__ . "/../uploads", 0777, true);
      }

      if (move_uploaded_file($tmp, $destAbs)) {
        $stmt = $conn->prepare("INSERT INTO archives 
          (user_id, kode_arsip, judul, kategori, deskripsi, tanggal_arsip, nama_file, path_file, ukuran_file, tipe_file)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssssis",
          $user_id, $kode, $judul, $kategori, $deskripsi, $tanggal, $origName, $destRel, $size, $type
        );
        if ($stmt->execute()) {
          header("Location: index.php");
          exit;
        } else {
          $error = "Gagal simpan ke database.";
        }
      } else {
        $error = "Gagal memindahkan file upload.";
      }
    }
  }
}
$autoKode = generate_kode_arsip($conn);
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Arsip</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="card">
  <h2>Tambah Arsip</h2>
  <?php if ($error) echo "<p class='error'>$error</p>"; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Kode Arsip</label>
    <input type="text" name="kode_arsip" value="<?= htmlspecialchars($autoKode) ?>" readonly>

    <label>Judul</label>
    <input type="text" name="judul" required>

    <label>Kategori</label>
    <input type="text" name="kategori" required>

    <label>Tanggal Arsip</label>
    <input type="date" name="tanggal_arsip" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4"></textarea>

    <label>Upload File</label>
    <input type="file" name="file" required>

    <button type="submit">Simpan</button>
    <a class="btn" href="index.php">Kembali</a>
  </form>
</div>
</body>
</html>
