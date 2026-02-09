<?php 
require_once 'config/database.php';

class Pelanggan {

    private $conn;

    public function __construct() {
        $db = new Database;
        $this->conn = $db->getConnection();
    }

    public function tampilkanSemuaPelanggan() {
        $sql = "SELECT * FROM pelanggan";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function tambahpelanggan($nama, $alamat) {
        $sql = "INSERT INTO pelanggan (nama, alamat) VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $nama, $alamat);

        return $stmt->execute();
    }
}
