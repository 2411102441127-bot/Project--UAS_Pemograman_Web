<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location: ../../login.php");
    exit;
}
?>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #f4f6fb;          /* background cerah */
        font-family: Arial, sans-serif;
        color: #3fb0f7ff;                  /* teks lebih gelap */
    }

    .sidebar {
        width: 240px;
        height: 100vh;
        position: fixed;
        background: #ffffff;          /* sidebar putih bersih */
        padding-top: 25px;
        box-shadow: 2px 0 12px rgba(90, 221, 235, 0.15);
        border-right: 1px solid #e0e4ec;
    }

    .sidebar h2 {
        text-align: center;
        color: #007bff;               /* biru cerah */
        margin-bottom: 40px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .sidebar a {
        display: block;
        padding: 14px 25px;
        color: #444;                  /* teks gelap */
        text-decoration: none;
        font-size: 15px;
        transition: 0.25s;
        border-left: 3px solid transparent;
    }

    .sidebar a:hover {
        background: #e8f1ff;          /* biru muda */
        color: #007bff;
        border-left: 3px solid #007bff;
    }

    .sidebar a.active {
        background: #e8f1ff;
        color: #007bff;
        font-weight: bold;
        border-left: 3px solid #007bff;
    }

    .sidebar a.logout {
        color: #d9534f;               /* merah cerah */
        font-weight: bold;
    }

    .sidebar a.logout:hover {
        background: #ffe9e9;
        color: #b52b27;
        border-left: 3px solid #d9534f;
    }

    .content {
        margin-left: 240px;
        padding: 30px;
    }
</style>

<div class="sidebar">
    <h2>INVENTORY</h2>

    <a href="../dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">🏠 Dashboard</a>

    <a href="../barang/index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'barang') ? 'active' : '' ?>">📦 Data Barang</a>

    <a href="../kategori/index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'kategori') ? 'active' : '' ?>">📁 Data Kategori</a>

    <a href="../../admin/dashboard.php" style="color:#ff6b6b;">🚪Logout</a>
</div>
