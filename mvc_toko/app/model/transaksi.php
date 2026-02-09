<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();
$query = "SELECT * FROM transaksi";
$result = $conn->query($query);

class Transaksi
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaTransaksi()
    {
        $sql = "SELECT transaksi.*, barang.nama AS nama_barang
            FROM transaksi
            JOIN barang ON transaksi.id_barang = barang.id_barang";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function tambahtransaksi($nama, $jumlah, $total_harga)
    {
        $sql = "INSERT INTO transaksi (nama_barang, jumlah, total_harga)
            VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $nama, $jumlah, $total_harga);

        return $stmt->execute();
    }
}
