<?php
require_once 'app/model/transaksi.php';

class TransaksiController
{
   public function daftarTransaksi() {
    $transaksi = new Transaksi();
    $data = $transaksi->tampilkanSemuaTransaksi();
    require 'app/view/transaksi_views.php';
}

    public function tambah() {
        include "app/view/tambahtransaksi.php";
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama_barang'];
            $jumlah = $_POST['jumlah'];
            $total_harga = $_POST['total_harga'];
            
            $model = new Transaksi();
            $model->tambahtransaksi($nama, $jumlah,$total_harga);

            // kembali ke daftar transaksi
            header("Location: index.php?action=transaksi");
            exit;
        }
    }
}
