<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    mysqli_query($koneksi, "DELETE FROM activity_logs WHERE user_id = '$user_id'");
}

session_unset();
session_destroy();

header("Location: login.php?pesan=logout_sukses");
exit();
?>