<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input Produk</title>
    <link rel="stylesheet" href="/OOP/style.css">
</head>
<body>
    <h2>Hasil Input Produk/Jasa Cafe</h2>
    <?php
    if (isset($_GET['name'])) {
        echo "<div class='result'>";
        echo "Nama Produk: " . htmlspecialchars($_GET['name']) . "<br>";
        echo "Tipe: " . htmlspecialchars($_GET['type']) . "<br>";
        echo "Harga: " . htmlspecialchars($_GET['price']) . "<br>";
        echo "Deskripsi: " . htmlspecialchars($_GET['description']) . "<br>";
        echo "Kategori: " . htmlspecialchars($_GET['category']) . "<br>";
        echo "Tersedia: " . (isset($_GET['is_available']) ? 'Ya' : 'Tidak') . "<br>";
        echo "</div>";
    }

    // Tampilkan semua data produk dari database
    require_once 'database.php';
    $db = new Database();
    $result = $db->conn->query("SELECT id_product, name, type, price, category, is_available FROM products ORDER BY id_product DESC");
    echo "<h3>Daftar Produk/Jasa Cafe</h3>";
    if ($result && $result->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Nama</th><th>Tipe</th><th>Harga</th><th>Kategori</th><th>Tersedia</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_product'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['price']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td>" . ($row['is_available'] ? 'Ya' : 'Tidak') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Tidak ada produk/jasa terdaftar.</p>";
    }
    ?>
    <a href="add_product.php">Kembali ke Form Produk</a>
</body>
</html>
