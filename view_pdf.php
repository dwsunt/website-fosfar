<?php
include 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = $conn->query("SELECT * FROM documents WHERE id = $id");
if ($query->num_rows == 0) {
    die("Data tidak ditemukan.");
}
$data = $query->fetch_assoc();
$file = "uploads/" . $data['file_name'];
if (!file_exists($file)) {
    die("File tidak ditemukan.");
}
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($file) . '"');
readfile($file);
exit;
