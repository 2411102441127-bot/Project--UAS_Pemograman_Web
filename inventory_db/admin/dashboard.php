<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location: ../admin/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Inventory</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f0f4ff; /* Warna biru pastel */
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #333;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: #ffffff;
            padding: 15px 25px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .navbar h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #2b6cb0;
        }

        .navbar a {
            color: #e53e3e;
            text-decoration: none;
            font-weight: bold;
        }

        /* CONTENT */
        .container {
            padding: 40px;
        }

        h2 {
            font-size: 30px;
            margin-bottom: 10px;
            color: #2b6cb0;
        }

        p.subtitle {
            color: #4a5568;
            margin-top: -5px;
            margin-bottom: 30px;
        }

        /* GRID CARD MENU */
        .grid-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .menu-card {
            background: #7de2e5ff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: .3s;
            border: 1px solid #e2e8f0;
        }

        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            border-color: #90cdf4;
        }

        .menu-title {
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: bold;
            color: #2c5282;
        }

        .menu-desc {
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 20px;
        }

        .btn-card {
            display: inline-block;
            padding: 10px 18px;
            background: #3182ce;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: .2s;
        }

        .btn-card:hover {
            background: #2c5282;
        }

    </style>
</head>

<body>

<div class="navbar">
    <h1>Dashboard Inventory</h1>
    <a href="../admin/login.php">Logout</a>
</div>

<div class="container">
    <h2>Selamat Datang di Dashboard Inventory</h2>
    <p class="subtitle">Silakan pilih menu untuk mengelola data.</p>

    <div class="grid-menu">

        <!-- CARD 1 -->
        <div class="menu-card">
            <div class="menu-title">Data Barang</div>
            <div class="menu-desc">Kelola stok, upload foto barang, dan edit informasi.</div>
            <a href="barang/index.php" class="btn-card">Kelola Barang</a>
        </div>

        <!-- CARD 2 -->
        <div class="menu-card">
            <div class="menu-title">Kategori Barang</div>
            <div class="menu-desc">Tambahkan kategori baru dan perbaiki data kategori.</div>
            <a href="kategori/index.php" class="btn-card">Kelola Kategori</a>
        </div>

        <!-- CARD 3 -->
        <div class="menu-card">
            <div class="menu-title">Laporan</div>
            <div class="menu-desc">Cetak laporan barang & stok (opsional jika ingin ditambah).</div>
            <a href="Laporan.php" class="btn-card">Lihat Laporan</a>
        </div>

    </div>

</div>

</body>
</html>