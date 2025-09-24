<?php
require_once "database.php";
class Product {
    private $db;
    public function __construct() {
        $this->db = (new Database())->conn;
    }
    public function add($data) {
        $stmt = $this->db->prepare("INSERT INTO products (name, type, price, description, category, is_available) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdssi", $data['name'], $data['type'], $data['price'], $data['description'], $data['category'], $data['is_available']);
        return $stmt->execute();
    }
}
?>