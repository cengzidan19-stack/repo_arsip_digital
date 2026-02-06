<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $pass  = $_POST["password"] ?? "";

  $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email=? LIMIT 1");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($res->num_rows === 1) {
    $user = $res->fetch_assoc();
    if (password_verify($pass, $user["password_hash"])) {
      $_SESSION["user_id"] = $user["id"];
      $_SESSION["name"] = $user["name"];
      header("Location: ../archive/index.php");
      exit;
    }
  }
  $error = "Email atau password salah.";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Arsip Digital</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="card">
  <h2>Login</h2>
  <?php if ($error) echo "<p class='error'>$error</p>"; ?>
  <form method="post">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Masuk</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Register</a></p>
</div>
</body>
</html>
