<?php
session_start();
include 'koneksi.php'; // Sesuaikan dengan nama file koneksi databasemu

// Pastikan hanya user yang sudah login yang bisa menambah tugas
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil user_id dari session login
    $user_id = $_SESSION['user_id'];
    
    // Ambil data dari form HTML dan bersihkan datanya
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    $remind_me = mysqli_real_escape_string($conn, $_POST['remind_me']);

    // Query untuk memasukkan data ke tabel tasks
    $query = "INSERT INTO tasks (user_id, title, description, category, priority, deadline, remind_me) 
              VALUES ('$user_id', '$title', '$description', '$category', '$priority', '$deadline', '$remind_me')";

    if (mysqli_query($conn, $query)) {
        // Jika berhasil, arahkan kembali ke halaman dashboard/tugas dengan status sukses
        header("Location: dashboard.php?pesan= berhasil menambahkan tugas ");
        exit();
    } else {
        echo "Gagal menambahkan tugas: " . mysqli_error($conn);
    }
}
?>