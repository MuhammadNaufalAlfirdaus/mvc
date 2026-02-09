<?php 
class Database {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbname = "db_toko";
    private $conn;

    public function __construct(){
        $this->connect();
    }


    private function connect(){
        $this->conn =new mysqli( $this->host, $this->user, $this->password, $this->dbname);
        
        if ($this->conn->connect_error) {
            # code...
            die("Koneksi Gagal : ".$this->conn->connect_error);
        }
    }

    public function getConnection(){
        return $this->conn;
    }

}
