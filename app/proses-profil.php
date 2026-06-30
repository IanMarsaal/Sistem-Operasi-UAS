<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$action  = isset($_GET['action']) ? $_GET['action'] : '';

// 1. PROSES UPDATE DATA PROFIL & FOTO (MENGGUNAKAN KOLOM PRODI & FAKULTAS)
if ($action == 'update_profile' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = mysqli_real_escape_string($koneksi, $_POST['fullname']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $prodi    = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $fakultas = mysqli_real_escape_string($koneksi, $_POST['fakultas']);
    
    $avatar_query = "";

    // Logika unggah file foto profil mahasiswa
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $file_name = $_FILES['avatar']['name'];
        $file_size = $_FILES['avatar']['size'];
        $file_tmp  = $_FILES['avatar']['tmp_name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $ekstensi_diizinkan)) {
            if ($file_size <= 2097152) { // Maksimal ukuran 2MB
                $new_avatar_name = "avatar_" . $user_id . "_" . time() . "." . $file_ext;
                $upload_dir = "uploads/";

                // Buat folder uploads otomatis jika belum ada di server
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file_tmp, $upload_dir . $new_avatar_name)) {
                    $avatar_query = ", avatar = '$new_avatar_name'";
                }
            }
        }
    }

    // UPDATE menggunakan nama kolom database asli milikmu: prodi & fakultas
    $sql = "UPDATE users SET 
            fullname = '$fullname', 
            email = '$email', 
            prodi = '$prodi', 
            fakultas = '$fakultas' 
            $avatar_query 
            WHERE id = '$user_id'";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['fullname'] = $fullname; // sinkronisasi sapaan dashboard
        catat_aktivitas($koneksi, $user_id, 'Edit Profil', 'Memperbarui informasi biodata personal dan foto akun.', 'bi-person-gear', 'warning');
        header("Location: profil.php?pesan=profile_sukses");
        exit();
    } else {
        die("Gagal memperbarui profil: " . mysqli_error($koneksi));
    }
}

// 2. PROSES UPDATE SETELAN SAKELAR NOTIFIKASI
if ($action == 'update_notif' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $notif_title   = mysqli_real_escape_string($koneksi, $_POST['notif_title']);
    $notif_message = mysqli_real_escape_string($koneksi, $_POST['notif_message']);
    
    $enable_notif  = isset($_POST['enable_notif']) ? 1 : 0;
    $show_desc     = isset($_POST['show_desc']) ? 1 : 0;
    $show_deadline = isset($_POST['show_deadline']) ? 1 : 0;

    $sql = "UPDATE users SET 
            notif_title = '$notif_title', 
            notif_message = '$notif_message', 
            enable_notif = '$enable_notif', 
            show_desc = '$show_desc', 
            show_deadline = '$show_deadline' 
            WHERE id = '$user_id'";

    if (mysqli_query($koneksi, $sql)) {
        catat_aktivitas($koneksi, $user_id, 'Edit Notifikasi', 'Mengubah preferensi alarm pop-up notifikasi tugas.', 'bi-bell-gear', 'info');
        header("Location: profil.php?pesan=notif_sukses");
        exit();
    } else {
        die("Gagal memperbarui setelan notifikasi: " . mysqli_error($koneksi));
    }
}

header("Location: profil.php");
exit();
?>