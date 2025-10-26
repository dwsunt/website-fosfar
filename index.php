<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KA OLIF - FOSFADAR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            background-color: #f4f7fa;
            color: #2d2d2d;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #6a11cb, #2575fc);
            color: #fff;
            height: 100vh;
            position: fixed;
            left: -240px;
            top: 0;
            padding: 25px;
            transition: left 0.3s ease;
            z-index: 1000;
            box-shadow: 4px 0 12px rgba(0,0,0,0.2);
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar h2 {
            font-size: 22px;
            margin-bottom: 20px;
            font-weight: 600;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            padding-bottom: 10px;
        }

        .sidebar a {
            display: block;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 15px;
            margin: 8px 0;
            border-radius: 8px;
            transition: background 0.3s, padding-left 0.2s;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            padding-left: 25px;
        }

        /* TOGGLE BUTTON */
        .toggle-btn {
            background: linear-gradient(to right, #00c9ff, #92fe9d);
            color: #fff;
            padding: 12px 18px;
            cursor: pointer;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .toggle-btn:hover {
            opacity: 0.9;
        }

        /* MAIN CONTENT */
        .content {
            flex-grow: 1;
            margin-left: 0;
            padding: 40px 30px;
            width: 100%;
            transition: margin-left 0.3s ease;
        }

        .content.shifted {
            margin-left: 240px;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .title {
            font-size: 34px;
            font-weight: 700;
            color: #34495e;
        }

        .subtitle {
            font-size: 15px;
            color: #7f8c8d;
            margin-top: 8px;
        }

        /* CARD QR */
        .card {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.07);
            padding: 25px;
            margin: 20px auto;
            width: 340px;
            text-align: center;
            transition: all 0.3s;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .qr img {
            max-width: 100%;
            height: auto;
            margin: 20px 0;
        }

        .card h3 {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 6px;
        }

        .card p {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 15px;
        }

        /* PENJELASAN QR */
        .qr-info {
            font-size: 15px;
            color: #555;
            background: #f0f3f7;
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
            line-height: 1.5;
        }

        .qr-info span {
            font-weight: bold;
            color: #2575fc;
        }

        /* LOGOUT BUTTON */
        .logout-btn {
            background: #ff6b6b;
            padding: 12px;
            color: white;
            border: none;
            border-radius: 6px;
            text-align: center;
            margin-top: 30px;
            cursor: pointer;
            text-decoration: none;
            display: block;
            font-weight: 600;
        }

        .logout-btn:hover {
            background-color: #e55050;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .card {
                width: 90%;
            }
            .toggle-btn {
                top: 15px;
                left: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h2>Menu</h2>
        <a href="upload.php">➕ Upload File Baru</a>
        <a href="produk.php">➕ Produk</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- Toggle Button -->
    <button class="toggle-btn" onclick="toggleSidebar()">☰ Menu</button>

    <!-- Main Content -->
    <div class="content" id="main-content">
        <div class="header">
            <div class="title">KA OLIF - FOSFADAR</div>
            <div class="subtitle">
                Jl. Kartini, Kelurahan Sendang Sari, Kecamatan Kisaran Barat, Kabupaten Asahan, Sumatera Utara 21214
            </div>
        </div>

        <?php
        $result = $conn->query("SELECT * FROM documents ORDER BY id DESC");
        while ($row = $result->fetch_assoc()):
            $link = "http://localhost/qr_web/view_pdf.php?id=" . $row['id'];
            $qrFile = "barcodes/qr_" . $row['id'] . ".png";
        ?>
        <div class="card">
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <p><?= htmlspecialchars($row['subtitle']) ?></p>
            <div class="qr">
                <a href="<?= $link ?>" target="_blank">
                    <img src="<?= $qrFile ?>" alt="QR Code">
                </a>
            </div>

            <!-- Penjelasan penggunaan QR Code -->
            <div class="qr-info">
                📱 <span>Cara Menggunakan:</span><br>
                Pindai QR Code di atas menggunakan kamera HP Anda atau aplikasi pemindai QR.<br>
                Setelah dipindai, Anda akan diarahkan langsung untuk melihat cara penyajian frozen food KA OLIF.
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- JavaScript -->
    <script>
        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle("active");
            document.getElementById("main-content").classList.toggle("shifted");
        }
    </script>

</body>
</html>
