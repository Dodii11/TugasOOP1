<?php
require_once "product.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi
    $required = ['name', 'type', 'price', 'description', 'category'];
    $isValid = true;
    foreach ($required as $field) {
        if(empty($_POST[$field])) {
            $isValid = false;
            break;
        }
    }
    if (!$isValid) {
        echo "Gagal menambahkan produk, Semua kolom wajib diisi !";
    } else {

    $product = new Product();
    $data = [
        'name' => $_POST['name'],
        'type' => $_POST['type'],
        'price' => $_POST['price'],
        'description' => $_POST['description'],
        'category' => $_POST['category'],
        'is_available' => isset($_POST['is_available']) ? 1 : 0
    ];
    if ($product->add($data)) {
        echo "Produk berhasil ditambahkan!";
    } else {
        echo "Gagal menambah produk.";
    }
}}
?>