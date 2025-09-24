<?php
class Database {
    public $conn;
    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "Sayangibu123", "cafe_db");
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
}
?>