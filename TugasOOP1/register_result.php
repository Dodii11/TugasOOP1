<!DOCTYPE html>
<html>
<head>
    <title>Hasil Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Hasil Input Register</h2>
    <?php
    if (isset($_GET['username'])) {
        echo "<div class='result'>";
        echo "Username: " . htmlspecialchars($_GET['username']) . "<br>";
        echo "Status: Registrasi berhasil!";
        echo "</div>";
    }

    // Tampilkan semua data user dari database
    require_once 'database.php';
    $db = new Database();
    $result = $db->conn->query("SELECT id_user, username FROM users ORDER BY id_user DESC");
    echo "<h3>Daftar User Terdaftar</h3>";
    if ($result && $result->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Username</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row['id_user'] . "</td><td>" . htmlspecialchars($row['username']) . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Tidak ada user terdaftar.</p>";
    }
    ?>
    <a href="register.php">Kembali ke Register</a>
</body>
</html>
