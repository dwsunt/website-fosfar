<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Kami</title>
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

        .content h1 {
            font-size: 34px;
            font-weight: 700;
            color: #34495e;
            text-align: center;
            margin-bottom: 40px;
        }

        .produk-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .produk-container img {
            width: 280px;
            height: 200px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .produk-container img:hover {
            transform: scale(1.05);
        }

        .deskripsi {
            font-size: 18px;
            color: #7f8c8d;
            text-align: center;
            margin-top: 10px;
        }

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
            .produk-container img {
                width: 90%;
                height: auto;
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
        <h1>PRODUK YANG KAMI JUAL</h1>

        <div class="produk-container">
            <img src="produk1.jpeg" alt="Produk 1">
            <img src="produk2.jpeg" alt="Produk 2">
            <img src="produk3.jpeg" alt="Produk 3">
        </div>

        <div class="deskripsi">
            FROZEN FOOD - Frozen Food Nugget Ikan Patin dan Daun Kelor
        </div>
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
