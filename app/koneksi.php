<?php
$host     = "database"; // Sesuaikan dengan nama service di docker-compose
$user     = "tugasku_so";
$password = "tugasku_231";
$database = "tugasku_db_so";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi Global Perekam Aktivitas Otomatis
function catat_aktivitas($koneksi, $user_id, $type, $desc, $icon, $color) {
    $type = mysqli_real_escape_string($koneksi, $type);
    $desc = mysqli_real_escape_string($koneksi, $desc);
    $icon = mysqli_real_escape_string($koneksi, $icon);
    $color = mysqli_real_escape_string($koneksi, $color);
    
    $sql = "INSERT INTO activity_logs (user_id, activity_type, description, icon, color) 
            VALUES ('$user_id', '$type', '$desc', '$icon', '$color')";
    mysqli_query($koneksi, $sql);
}

?>