<?php
include 'koneksi.php';

// Query untuk membuat tabel users
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    nim VARCHAR(25) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    fakultas VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($koneksi, $sql)) {
    echo "<h1 style='color:green; text-align:center; margin-top:50px;'>🎉 Tabel 'users' Berhasil Dibuat!</h1>";
    echo "<p style='text-align:center;'><a href='login.php'>Ke Halaman Login</a></p>";
} else {
    echo "Gagal membuat tabel: " . mysqli_error($koneksi);
}
?>