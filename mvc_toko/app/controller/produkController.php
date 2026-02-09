<?php
require_once 'app/model/produk.php';

class produkController
{

    // ============================
    // TAMPIL PRODUK
    // ============================
    public function daftarProduk()
    {
        $produk = new Produk();
        $data = $produk->tampilkanSemuaProduk();
        require 'app/view/produk_views.php';
    }

    // ============================
    // TAMPIL FORM TAMBAH PRODUK
    // ============================
    public function tambah()
    {
        include "app/view/tambahbarang.php";
    }

    // ============================
    // SIMPAN PRODUK BARU
    // ============================
    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $harga = $_POST['harga'];
            $stok = $_POST['stok'];

            $model = new Produk();
            $model->tambahbarang($nama, $harga, $stok);

            header("Location: index.php?action=produk");
            exit;
        }
    }

    // ============================
    // TAMPIL FORM EDIT PRODUK
    // ============================
    public function edit()
    {
        $id = $_GET['id'];   // ← ambil id dari URL

        $model = new Produk();
        $data = $model->getProdukById($id);

        include "app/view/editbarang.php";
    }

    public function hapus()
    {
        $id = $_GET['id'];

        $model = new Produk();
        $model->hapusBarang($id);
        header("Location: index.php?action=produk");
        exit;
    }


    // ============================
    // UPDATE PRODUK
    // ============================
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id'];
            $nama = $_POST['nama'];
            $harga = $_POST['harga'];
            $stok = $_POST['stok'];

            $model = new Produk();
            $model->updateBarang($id, $nama, $harga, $stok);

            header("Location: index.php?action=produk");
            exit;
        }

    }

}
