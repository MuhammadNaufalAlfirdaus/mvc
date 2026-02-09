<?php
require_once 'config/Database.php';

// buat koneksi
$db = new Database();
$conn = $db->getConnection();

// ambil data dari tabel pelanggan
$query = "SELECT * FROM transaksi";
$result = $conn->query($query);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Transaksi - MVC Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f3f7, #c9d6ff);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 90px;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: #ffffff;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 10px 40px;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            color: #1f3a93 !important;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .navbar-nav .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.4s ease;
            position: relative;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            display: block;
            margin-top: 5px;
            right: 0;
            background: #1f3a93;
            transition: width 0.4s ease;
            -webkit-transition: width 0.4s ease;
        }

        .navbar-nav .nav-link:hover::after {
            width: 100%;
            left: 0;
            background: #0d6efd;
        }

        .navbar-nav .nav-link:hover {
            color: #1f3a93 !important;
        }

        .nav-link.active {
            color: #0d6efd !important;
            font-weight: 600;
            border-bottom: none !important;
        }

        .nav-link.active::after {
            width: 100%;
            left: 0;
            background: #0d6efd;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            text-transform: uppercase;
            font-weight: 600;
        }

        table {
            width: 80%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        thead {
            background: #0d6efd;
            color: #fff;
        }

        th,
        td {
            padding: 14px 18px;
            text-align: center;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:nth-child(even) {
            background-color: #f7f9ff;
        }

        tbody tr:hover {
            background: rgba(13, 110, 253, 0.1);
        }

        td {
            color: #333;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">🛍️ MVC Toko</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?action=produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="index.php?action=pelanggan">Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="index.php?action=transaksi">Transaksi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Pelanggan -->
    <h2>Data Produk</h2>
    <a href="index.php?action=produk&subaction=tambah" class="btn btn-primary mb-3">+ Tambah Produk</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['harga'] ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>
                        <a href="index.php?action=produk&subaction=edit&id=<?= $row['id_barang']; ?>"
                            class="btn btn-warning btn-sm">Edit</a>


                        <a href="index.php?action=produk&subaction=hapus&id=<?= $row['id_barang']; ?>"
                            onclick="return confirm('Yakin ingin menghapus produk ini?');"
                            class="btn btn-danger btn-sm">Hapus</a>

                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>