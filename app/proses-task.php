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

// 1. PROSES TAMBAH TUGAS (CREATE)
if ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = mysqli_real_escape_string($koneksi, $_POST['title']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $category    = mysqli_real_escape_string($koneksi, $_POST['category']);
    $priority    = mysqli_real_escape_string($koneksi, $_POST['priority']);
    $deadline    = mysqli_real_escape_string($koneksi, $_POST['deadline']);
    $remind_me   = mysqli_real_escape_string($koneksi, $_POST['remind_me']);

    $sql = "INSERT INTO tasks (user_id, title, description, category, priority, deadline, remind_me) 
            VALUES ('$user_id', '$title', '$description', '$category', '$priority', '$deadline', '$remind_me')";
    
    if (mysqli_query($koneksi, $sql)) {
        // Catat log dulu, baru lakukan redirect
        catat_aktivitas($koneksi, $user_id, 'Tambah Tugas', "Membuat tugas baru: $title", 'bi-check2-square', 'success');
        header("Location: tasks.php?pesan=tambah_sukses");
        exit();
    } else {
        die("Gagal menambah data ke database: " . mysqli_error($koneksi));
    }
}

// 2. PROSES PINDAH STATUS JADI SELESAI (UPDATE COMPLETE)
if ($action == 'complete') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Ambil judul tugas terlebih dahulu untuk kebutuhan spesifik deskripsi log
    $tugas_info = mysqli_query($koneksi, "SELECT title FROM tasks WHERE id='$id' AND user_id='$user_id'");
    $data_tugas = mysqli_fetch_assoc($tugas_info);
    $title      = $data_tugas['title'];

    $sql = "UPDATE tasks SET status = 'Completed' WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($koneksi, $sql)) {
        catat_aktivitas($koneksi, $user_id, 'Tugas Selesai', "Menyelesaikan pengerjaan tugas kuliah: $title", 'bi-check-circle-fill', 'success');
        header("Location: tasks.php?pesan=complete_sukses");
        exit();
    } else {
        die("Gagal memperbarui status tugas: " . mysqli_error($koneksi));
    }
}

// 3. PROSES RESET STATUS JADI PENDING (UPDATE PENDING)
if ($action == 'pending') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $tugas_info = mysqli_query($koneksi, "SELECT title FROM tasks WHERE id='$id' AND user_id='$user_id'");
    $data_tugas = mysqli_fetch_assoc($tugas_info);
    $title      = $data_tugas['title'];

    $sql = "UPDATE tasks SET status = 'Pending' WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($koneksi, $sql)) {
        catat_aktivitas($koneksi, $user_id, 'Reset Tugas', "Mengubah kembali status tugas menjadi pending: $title", 'bi-arrow-counterclockwise', 'info');
        header("Location: tasks.php");
        exit();
    } else {
        die("Gagal membatalkan status selesai tugas: " . mysqli_error($koneksi));
    }
}

// 4. PROSES HAPUS (DELETE)
if ($action == 'delete') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $tugas_info = mysqli_query($koneksi, "SELECT title FROM tasks WHERE id='$id' AND user_id='$user_id'");
    $data_tugas = mysqli_fetch_assoc($tugas_info);
    $title      = $data_tugas['title'];

    $sql = "DELETE FROM tasks WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($koneksi, $sql)) {
        catat_aktivitas($koneksi, $user_id, 'Hapus Tugas', "Menghapus data tugas dari list utama secara permanen: $title", 'bi-trash3-fill', 'danger');
        header("Location: tasks.php");
        exit();
    } else {
        die("Gagal menghapus tugas dari database: " . mysqli_error($koneksi));
    }
}

// 5. PROSES UPDATE DATA TUGAS (EDIT)
if ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') { 
    $id          = mysqli_real_escape_string($koneksi, $_POST['id']);
    $title       = mysqli_real_escape_string($koneksi, $_POST['title']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $category    = mysqli_real_escape_string($koneksi, $_POST['category']);
    $priority    = mysqli_real_escape_string($koneksi, $_POST['priority']);
    $deadline    = mysqli_real_escape_string($koneksi, $_POST['deadline']);
    $remind_me   = mysqli_real_escape_string($koneksi, $_POST['remind_me']);

    $sql = "UPDATE tasks SET 
            title = '$title', 
            description = '$description', 
            category = '$category', 
            priority = '$priority', 
            deadline = '$deadline', 
            remind_me = '$remind_me' 
            WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($koneksi, $sql)) {
        catat_aktivitas($koneksi, $user_id, 'Edit Tugas', "Mengubah rincian detail data tugas menjadi: $title", 'bi-pencil-square', 'warning');
        header("Location: tasks.php?pesan=update_sukses");
        exit();
    } else {
        die("Gagal memperbarui data di database: " . mysqli_error($koneksi));
    }
}

// Pengaman jika akses ilegal tanpa parameter action
header("Location: tasks.php");
exit();
?>