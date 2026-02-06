<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name  = trim($_POST["name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $pass  = $_POST["password"] ?? "";

  if ($name === "" || $email === "" || $pass === "") {
    $error = "Semua field wajib diisi.";
  } else {
    $hash = password_hash($pass, PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hash);

    if ($stmt->execute()) {
      header("Location: login.php");
      exit;
    } else {
      $error = "Email sudah terdaftar atau terjadi error.";
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Arsip Digital</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="card">
  <h2>Register</h2>
  <?php if ($error) echo "<p class='error'>$error</p>"; ?>
  <form method="post">
    <label>Nama</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Daftar</button>
  </form>
  <p>Sudah punya akun? <a href="login.php">Login</a></p>
</div>
</body>
</html>
