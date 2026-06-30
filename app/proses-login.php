<?php
// Memulai session untuk menyimpan data login user
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    // Cari user berdasarkan email
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    
    // Jika user ditemukan
    if (mysqli_num_rows($query) === 1) {
        $data_user = mysqli_fetch_assoc($query);

        // Verifikasi password cocok atau tidak dengan yang di-hash
        if (password_verify($password, $data_user['password'])) {
            
            // Buat session untuk tanda masuk
            $_SESSION['is_login']  = true;
            $_SESSION['user_id']   = $data_user['id'];
            $_SESSION['fullname']  = $data_user['fullname'];
            $_SESSION['nim']       = $data_user['nim'];
            $_SESSION['prodi']     = $data_user['prodi'];
            catat_aktivitas($koneksi, $data_user['id'], 'Login', 'Berhasil masuk ke dalam sistem aplikasi.', 'bi-box-arrow-in-right', 'primary');

            // Alihkan ke halaman dashboard utama
            header("Location: dashboard.php");
            exit();
        }
    }

    // Jika gagal (email tidak ada atau password salah), tendang kembali ke login
    header("Location: login.php?pesan=gagal");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>