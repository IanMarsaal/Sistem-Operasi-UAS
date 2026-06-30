<?php
session_start();
include 'koneksi.php';

// 1. Catat aktivitas logout terlebih dahulu sebelum session dihancurkan
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    catat_aktivitas($koneksi, $user_id, 'Logout', 'Keluar dari sesi aman aplikasi.', 'bi-box-arrow-left', 'secondary');
}

// 2. Bersihkan dan hancurkan seluruh data session login
session_unset();
session_destroy();

// 3. Alihkan kembali ke pintu login dengan aman
header("Location: login.php?pesan=logout_sukses");
exit();
?>