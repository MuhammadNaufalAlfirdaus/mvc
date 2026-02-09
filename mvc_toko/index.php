<?php
require_once "config/database.php";
require_once "app/controller/produkController.php";
require_once "app/controller/pelangganController.php";
require_once "app/controller/transaksiController.php";

$action = $_GET['action'] ?? 'index';
$subaction = $_GET['subaction'] ?? null;

switch ($action) {


    case 'pelanggan':
        $controller = new pelangganController();

        switch ($subaction) {
            case 'tambah':
                $controller->tambah();
                break;

            case 'simpan':
                $controller->simpan();
                break;

            default:
                $controller->daftarPelanggan();
                break;
        }
        break;

    case 'transaksi':
        $controller = new TransaksiController();

        switch ($subaction) {
            case 'tambah':
                $controller->tambah();
                break;

            case 'simpan':
                $controller->simpan();
                break;

            default:
                $controller->daftarTransaksi();
                break;
        }
        break;

    case 'produk':
        $controller = new produkController();

        switch ($subaction) {
            case 'tambah':
                $controller->tambah();
                break;

            case 'simpan':
                $controller->simpan();
                break;

            case 'edit':
                $controller->edit();
                break;

            case 'update':
                $controller->update();
                break;

            case 'hapus':
                $controller->hapus();
                break;


            default:
                $controller->daftarProduk();
                break;
        }
        break;

    default:
        require_once 'app/view/index.php';
}
