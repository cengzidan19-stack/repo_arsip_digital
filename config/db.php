<?php

// $host = "localhost";
// $user = "root";
// $pass = "";
// $db = "db_arsip";

// $conn = new mysqli($host, $user, $pass, $db);
// if ($conn->connect_error) {
//     die("Koneksi DB gagal: " . $conn->connect_error);
// }
// $conn->set_charset("utf8mb4");

$host = getenv("DB_HOST") ?: "localhost";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASS") ?: "";
$db   = getenv("DB_NAME") ?: "db_arsip";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi DB gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
