<?php
session_start();
include 'koneksi.php';

// Proteksi halaman lengkap
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$action  = isset($_GET['action']) ? $_GET['action'] : '';

// 1. PROSES ADD COURSE (TAMBAH JADWAL)
if ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = mysqli_real_escape_string($koneksi, $_POST['course_name']);
    $day         = mysqli_real_escape_string($koneksi, $_POST['day']);
    $time        = mysqli_real_escape_string($koneksi, $_POST['time']);
    $lecturer    = mysqli_real_escape_string($koneksi, $_POST['lecturer']);
    $room        = mysqli_real_escape_string($koneksi, $_POST['room']);

    $sql = "INSERT INTO schedules (user_id, course_name, day, time, lecturer, room) 
            VALUES ('$user_id', '$course_name', '$day', '$time', '$lecturer', '$room')";
    
    if (mysqli_query($koneksi, $sql)) {
        // Log dicatat tepat sebelum redirect sukses
        catat_aktivitas($koneksi, $user_id, 'Tambah Jadwal', "Menambahkan kelas baru ke kalender: $course_name", 'bi-calendar-plus', 'info');
        header("Location: jadwal.php?pesan=tambah_sukses");
        exit();
    } else {
        die("Gagal menambah jadwal: " . mysqli_error($koneksi));
    }
}

// 2. PROSES UPDATE COURSE (EDIT JADWAL)
if ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id          = mysqli_real_escape_string($koneksi, $_POST['id']);
    $course_name = mysqli_real_escape_string($koneksi, $_POST['course_name']);
    $day         = mysqli_real_escape_string($koneksi, $_POST['day']);
    $time        = mysqli_real_escape_string($koneksi, $_POST['time']);
    $lecturer    = mysqli_real_escape_string($koneksi, $_POST['lecturer']);
    $room        = mysqli_real_escape_string($koneksi, $_POST['room']);

    $sql = "UPDATE schedules SET 
            course_name = '$course_name', 
            day = '$day', 
            time = '$time', 
            lecturer = '$lecturer', 
            room = '$room' 
            WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($koneksi, $sql)) {
        // Log mencatat rincian perubahan nama mata kuliah baru
        catat_aktivitas($koneksi, $user_id, 'Edit Jadwal', "Mengubah rincian informasi kelas menjadi: $course_name", 'bi-calendar-event', 'warning');
        header("Location: jadwal.php?pesan=update_sukses");
        exit();
    } else {
        die("Gagal memperbarui jadwal: " . mysqli_error($koneksi));
    }
}

// 3. PROSES DELETE COURSE (HAPUS JADWAL)
if ($action == 'delete') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Trik Cerdas: Ambil nama mata kuliah dulu sebelum datanya dihapus permanen
    $jadwal_info = mysqli_query($koneksi, "SELECT course_name FROM schedules WHERE id='$id' AND user_id='$user_id'");
    $data_jadwal = mysqli_fetch_assoc($jadwal_info);
    $course_name = $data_jadwal['course_name'];

    $sql = "DELETE FROM schedules WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($koneksi, $sql)) {
        // Log mencatat detail spesifik nama mata kuliah yang dihancurkan
        catat_aktivitas($koneksi, $user_id, 'Hapus Jadwal', "Menghapus kelas tetap dari kalender mingguan: $course_name", 'bi-calendar-x', 'danger');
        header("Location: jadwal.php?pesan=hapus_sukses");
        exit();
    } else {
        die("Gagal menghapus jadwal: " . mysqli_error($koneksi));
    }
}

// Pengaman jika ada akses folder ilegal tanpa parameter action
header("Location: jadwal.php");
exit();
?>