<!DOCTYPE html>
<html>

<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5">

    <div class="container">
        <h2 class="text-center">Edit Produk</h2>
        <form action="index.php?action=produk&subaction=update" method="POST">
            <input type="hidden" name="id" value="<?= $data['id_barang']; ?>">

            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text" class="form-control" name="nama" value="<?= $data['nama']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" class="form-control" name="harga" value="<?= $data['harga']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" class="form-control" name="stok" value="<?= $data['stok']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>


    </div>

</body>

</html>