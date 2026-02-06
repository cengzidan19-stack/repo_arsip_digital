<?php
session_start();
require_once __DIR__ . "/../config/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: ../auth/login.php"); exit; }

$q = trim($_GET["q"] ?? "");
$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM archives WHERE user_id=? ";
$params = [];
$types = "i";
$params[] = $user_id;

if ($q !== "") {
  $sql .= "AND (kode_arsip LIKE ? OR judul LIKE ? OR kategori LIKE ?) ";
  $types .= "sss";
  $like = "%$q%";
  $params[] = $like; $params[] = $like; $params[] = $like;
}
$sql .= "ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$data = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Arsip</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
  <div class="topbar">
    <h2>Arsip Digital</h2>
    <div>
      <span>Halo, <?= htmlspecialchars($_SESSION["name"]) ?></span>
      <a class="btn btn-sm btn-hapus" href="../auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="row">
    <a class="btn btn-sm btn-edit" href="add.php">+ Tambah Arsip</a>
    <form method="get" class="search">
      <input type="text" name="q" placeholder="Cari kode/judul/kategori..." value="<?= htmlspecialchars($q) ?>">
      <button type="submit" class="btn btn-sm btn-edit">Cari</button>
    </form>
  </div>

  <table>
    <thead>
      <tr>
        <th>Kode</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>File</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while($r = $data->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r["kode_arsip"]) ?></td>
        <td><?= htmlspecialchars($r["judul"]) ?></td>
        <td><?= htmlspecialchars($r["kategori"]) ?></td>
        <td><?= htmlspecialchars($r["tanggal_arsip"]) ?></td>
        <td>
          <?= htmlspecialchars($r["nama_file"]) ?>
          <a href="download.php?id=<?= $r["id"] ?>">(download)</a>
        </td>
        <td>
          <a class="btn btn-sm btn-edit" href="edit.php?id=<?= $r["id"] ?>">Edit</a>
          <a class="btn btn-sm btn-hapus" href="delete.php?id=<?= $r["id"] ?>" onclick="return confirm('Hapus arsip ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
      <?php if ($data->num_rows === 0): ?>
      <tr><td colspan="6" style="text-align:center;">Belum ada arsip.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
