<?php
include 'koneksi.php';

if (isset($_POST['submit_reset'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['reset_email']);
    $password_mentah = mysqli_real_escape_string($koneksi, $_POST['new_password']);
    
    // ENKRIPSI MENGGUNAKAN BCRYPT STANDARD
    $password_baru = password_hash($password_mentah, PASSWORD_DEFAULT);
    
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $update_query = mysqli_query($koneksi, "UPDATE users SET password = '$password_baru' WHERE email = '$email'");
        
        if ($update_query) {
            header("Location: login.php?pesan=reset_sukses");
            exit();
        }
    } else {
        header("Location: login.php?pesan=reset_gagal");
        exit();
    }
}

header("Location: login.php");
exit();
?>