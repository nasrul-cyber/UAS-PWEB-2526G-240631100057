<?php
$koneksi = mysqli_connect("localhost", "root", "", "pemweb13");

// Hapus tabel user lama kalau ada
mysqli_query($koneksi, "DROP TABLE IF EXISTS user");

// Buat tabel user baru
$sql = "CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($koneksi, $sql)) {
    echo "<p style='color:green'>✅ Tabel user berhasil dibuat!</p>";
} else {
    echo "<p style='color:red'>❌ Gagal: " . mysqli_error($koneksi) . "</p>";
}

echo "<br><a href='register.php'>➡️ Klik di sini untuk Register</a>";
?>