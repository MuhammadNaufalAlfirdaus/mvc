<?php
require_once 'config/database.php';

class Produk
{
    private $conn;

    public function __construct()
    {
        $database = new Database;
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaProduk()
    {
        $sql = "SELECT * FROM barang";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProdukById($id)
    {
        $sql = "SELECT * FROM barang WHERE id_barang = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahBarang($nama, $harga, $stok)
    {
        $sql = "INSERT INTO barang (nama, harga, stok) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $nama, $harga, $stok);
        return $stmt->execute();
    }

    // ❗ Fungsi updateBarang HANYA 1 KALI
    public function updateBarang($id, $nama, $harga, $stok)
    {
        $sql = "UPDATE barang SET nama = ?, harga = ?, stok = ? WHERE id_barang = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siii", $nama, $harga, $stok, $id);
        return $stmt->execute();
    }

    public function hapusBarang($id)
    {
        $query = "DELETE FROM barang WHERE id_barang = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


}
