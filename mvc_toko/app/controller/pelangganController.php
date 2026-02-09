<?php
require_once 'app/model/pelanggan.php';

class pelangganController {

    public function daftarPelanggan() {
        $model = new Pelanggan();
        $data = $model->tampilkanSemuaPelanggan();

        // kirim data ke view
        include "app/view/pelanggan_views.php";
    }

    public function tambah() {
        include "app/view/tambahpelanggan.php";
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $alamat = $_POST['alamat'];

            $model = new Pelanggan();
            $model->tambahpelanggan($nama, $alamat);

            // kembali ke daftar pelanggan
            header("Location: index.php?action=pelanggan");
            exit;
        }
    }
}
