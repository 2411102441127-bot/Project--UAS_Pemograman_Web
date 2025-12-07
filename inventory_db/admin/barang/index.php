<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location: ../../login.php");
    exit;
}

include "../koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #edf3ff; /* Biru pastel lembut */
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #333;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: #ffffff;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .navbar h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #2b6cb0;
        }

        .navbar a {
            color: #e53e3e;
            text-decoration: none;
            font-weight: bold;
        }

        /* CONTENT */
        .container {
            padding: 35px;
        }

        .title-box {
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h2 {
            margin: 0;
            color: #2c5282;
        }

        .btn-tambah {
            background: #3182ce;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            transition: .2s;
        }

        .btn-tambah:hover {
            background: #2b6cb0;
        }

        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        table th {
            background: #e6f0ff;
            padding: 14px;
            color: #2b6cb0;
            font-weight: 600;
            border-bottom: 2px solid #d0e1ff;
        }

        table td {
            padding: 14px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
            font-size: 15px;
        }

        table tr:hover td {
            background: #f6fbff;
        }

        .foto-barang {
            width: 70px;
            border-radius: 6px;
            box-shadow: 0 0 6px rgba(0,0,0,0.15);
        }

        /* BUTTON AKSI */
        .btn-edit {
            padding: 7px 12px;
            background: #f7c948;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-delete {
            padding: 7px 12px;
            background: #e53e3e;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-edit:hover { background: #d4a72c; }
        .btn-delete:hover { background: #c53030; }

    </style>
</head>

<body>

<div class="navbar">
    <h1>Data Barang</h1>
    <a href="../dashboard.php">🚪Logout</a>
</div>

<div class="container">

    <div class="title-box">
        <h2>Daftar Barang</h2>
        <a href="tambah.php" class="btn-tambah">+ Tambah Barang</a>
    </div>

    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = mysqli_query($koneksi, 
        "SELECT barang.*, kategori.nama_kategori 
         FROM barang 
         LEFT JOIN kategori ON barang.id_kategori = kategori.id_kategori
         ORDER BY id_barang DESC");

        while ($row = mysqli_fetch_assoc($query)):
        ?>
        <tr>
            <td>
                <?php if ($row['gambar']): ?>
                    <img src="uploads/<?= $row['gambar'] ?>" class="foto-barang">
                <?php else: ?>
                    <span style="color:#888;">Tidak ada foto</span>
                <?php endif; ?>
            </td>

            <td><?= $row['nama_barang'] ?></td>
            <td><?= $row['nama_kategori'] ?: "-" ?></td>
            <td><?= $row['stok'] ?></td>

            <td>
                <a href="edit.php?id=<?= $row['id_barang'] ?>" class="btn-edit">Edit</a>
                <a href="hapus.php?id=<?= $row['id_barang'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
