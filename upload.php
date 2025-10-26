<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}
?>


<?php
include 'db.php';
require_once 'barcode_lib/qrlib.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $file = $_FILES['pdf_file'];
    if ($file['type'] == 'application/pdf') {
        $fileName = basename($file['name']);
        $targetPath = "uploads/" . $fileName;
        move_uploaded_file($file['tmp_name'], $targetPath);
        $stmt = $conn->prepare("INSERT INTO documents (title, subtitle, file_name) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $subtitle, $fileName);
        $stmt->execute();
        $docId = $stmt->insert_id;
        $link = "http://localhost/qr_web/view_pdf.php?id=" . $docId;
        $qrPath = "barcodes/qr_" . $docId . ".png";
        QRcode::png($link, $qrPath, QR_ECLEVEL_H, 10);
        header("Location: index.php");
        exit;
    } else {
        echo "Hanya file PDF yang diperbolehkan.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Upload PDF</title>
    <style>
        body { font-family: Arial; padding: 40px; }
        form { max-width: 400px; margin: auto; }
        input[type="text"], input[type="file"] {
            width: 100%; padding: 10px; margin-bottom: 15px;
        }
        input[type="submit"] {
            padding: 10px 20px;
        }
    </style>
</head>
<body>
    <h2>Upload File PDF dan Buat QR Code</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Judul Besar" required>
        <input type="text" name="subtitle" placeholder="Judul Kecil" required>
        <input type="file" name="pdf_file" accept=".pdf" required>
        <input type="submit" value="Upload dan Generate QR Code">
    </form>
    <p><a href="index.php">⬅️ Kembali</a></p>
</body>
</html>
