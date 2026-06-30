<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    // Ambil data dari form dan bersihkan (anti SQL Injection kasar)
    $fullname = mysqli_real_escape_string($koneksi, $_POST['fullname']);
    $nim      = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $prodi    = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $fakultas = mysqli_real_escape_string($koneksi, $_POST['fakultas']);

    // 1. Cek apakah Email atau NIM sudah pernah terdaftar
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email' OR nim='$nim'");
    if (mysqli_num_rows($cek_user) > 0) {
        // Jika sudah ada, kembalikan ke register dengan pesan error
        header("Location: register.php?pesan=terdaftar");
        exit();
    }

    // 2. Amankan password dengan Hashing
    $password = password_hash($password, PASSWORD_DEFAULT);

    // 3. Simpan data ke database
    $query_insert = "INSERT INTO users (fullname, nim, email, password, prodi, fakultas) 
                     VALUES ('$fullname', '$nim', '$email', '$password', '$prodi', '$fakultas')";

    if (mysqli_query($koneksi, $query_insert)) {
        // Jika sukses, lempar ke halaman login dengan sinyal sukses
        header("Location: login.php?pesan=registrasi_sukses");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: register.php");
    exit();
}
?>