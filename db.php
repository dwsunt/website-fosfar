<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "qr_web_db";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>