<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: wajib login
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Tangkap filter dan search dari URL
$search   = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($koneksi, $_GET['category']) : '';
$priority = isset($_GET['priority']) ? mysqli_real_escape_string($koneksi, $_GET['priority']) : '';
$status   = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : '';

// Susun query SQL dinamis
$query_sql = "SELECT * FROM tasks WHERE user_id = '$user_id'";

if ($search != '') {
    $query_sql .= " AND (title LIKE '%$search%' OR description LIKE '%$search%')";
}
if ($category != '' && $category != 'All Categories') {
    $query_sql .= " AND category = '$category'";
}
if ($priority != '' && $priority != 'All Priorities') {
    $query_sql .= " AND priority = '$priority'";
}
if ($status != '' && $status != 'All Status') {
    $query_sql .= " AND status = '$status'";
}

$query_sql .= " ORDER BY id DESC";
$result = mysqli_query($koneksi, $query_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugasku - Tugas Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; min-height: 100vh; }
        
        /* Sidebar layout */
        .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background-color: #ffffff; border-right: 1px solid #f0f0f0; padding: 30px 24px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-brand { font-size: 22px; font-weight: 700; color: #1a1a1a; letter-spacing: -0.5px; margin-bottom: 40px; padding-left: 12px; }
        .sidebar .nav-link { font-size: 14px; font-weight: 500; color: #6c757d; padding: 12px 16px; border-radius: 10px; margin-bottom: 6px; display: flex; align-items: center; gap: 12px; transition: all 0.2s ease; text-decoration: none; }
        .sidebar .nav-link:hover { color: #4fa3a5; background-color: #f8fbfb; }
        .sidebar .nav-link.active { background-color: rgba(79, 163, 165, 0.08); color: #4fa3a5 !important; border: 1px solid rgba(79, 163, 165, 0.3); }
        .btn-logout { color: #dc3545; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 12px; padding: 12px 16px; }
        
        /* Main Container layout */
        .main-content { margin-left: 260px; padding: 40px; }
        .dashboard-panel { background-color: #ffffff; border: 1px solid #f0f0f0; border-radius: 20px; padding: 40px; min-height: 85vh; position: relative; }
        
        /* Kotak Pencarian */
        .search-container { position: relative; width: 100%; }
        .search-icon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #a0a0a0; font-size: 16px; z-index: 10; }
        .search-input { padding-left: 48px !important; border-radius: 12px; border: 1px solid #e8e8e8; font-size: 14px; height: 46px; background-color: #ffffff; }
        .search-input:focus { border-color: #4fa3a5; box-shadow: 0 0 0 3px rgba(79, 163, 165, 0.1); }
        
        /* Dropdown Filter */
        .filter-select { min-width: 155px; width: auto; border-radius: 10px; border: 1px solid #e8e8e8; font-size: 13px; font-weight: 500; color: #495057; padding: 8px 38px 8px 14px !important; background-color: #ffffff; cursor: pointer; }
        .filter-select:focus { border-color: #4fa3a5; box-shadow: 0 0 0 3px rgba(79, 163, 165, 0.1); }
        
        /* Fab Floating Button (+) */
        .btn-fab { position: fixed; bottom: 40px; right: 40px; width: 54px; height: 54px; background-color: #4fa3a5; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; border: none; box-shadow: 0 4px 16px rgba(79, 163, 165, 0.4); transition: all 0.2s; z-index: 99; }
        .btn-fab:hover { background-color: #3f8486; color: white; transform: scale(1.05); }
        
        /* Task Cards */
        .task-item { border: 1px solid #f0f0f0; border-radius: 14px; padding: 18px 24px; margin-bottom: 12px; background-color: #fafafa; transition: all 0.2s; }
        .task-item:hover { border-color: #4fa3a5; background-color: #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
        .badge-priority { font-size: 11px; padding: 5px 10px; border-radius: 6px; font-weight: 600; text-transform: capitalize; }
        
        /* Badges Styling */
        .bg-low { background-color: #e2f0d9; color: #385723; }
        .bg-medium { background-color: #fff2cc; color: #7f6000; }
        .bg-high { background-color: #fce4d6; color: #c65911; }
        
        /* Forms styling inside drawer */
        .form-label { font-size: 13px; font-weight: 600; color: #1a1a1a; margin-bottom: 6px; }
        .form-control, .form-select { border-radius: 10px; padding: 10px 14px; border: 1px solid #dcdcdc; font-size: 14px; }
        .priority-group .btn-check:checked + .btn { background-color: #4fa3a5 !important; color: white !important; border-color: #4fa3a5 !important; }
        .priority-group .btn { border-radius: 10px; border: 1px solid #dcdcdc; font-size: 13px; font-weight: 500; color: #495057; padding: 8px 24px; background-color: #ffffff; }
        
        .reminder-clickable { transition: all 0.2s ease; border: 1px solid transparent; }
        .reminder-clickable:hover { opacity: 0.85; transform: translateY(-1px); }

        /* MODERMISASI POP-UP MODAL ALERT */
        .modal-notification .modal-content { border-radius: 24px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
        .reminder-icon-box { width: 74px; height: 74px; background-color: rgba(79, 163, 165, 0.1); color: #4fa3a5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 10px auto 20px; position: relative; }
        .success-icon-box { width: 74px; height: 74px; background-color: rgba(40, 167, 69, 0.1); color: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 34px; margin: 10px auto 20px; }
        .archive-icon-box { width: 74px; height: 74px; background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 10px auto 20px; }
        
        /* Ikon Bahaya/Hapus Merah Moderen */
        .delete-icon-box { width: 74px; height: 74px; background-color: rgba(220, 53, 69, 0.1); color: #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 10px auto 20px; }
        
        /* Animasi Lonceng Berdenting */
        .bell-active-ring { animation: ring-animation 2.5s ease infinite; transform-origin: 50% 0%; }
        @keyframes ring-animation {
            0% { transform: rotate(0); } 4% { transform: rotate(15deg); } 8% { transform: rotate(-15deg); } 12% { transform: rotate(12deg); } 16% { transform: rotate(-12deg); } 20% { transform: rotate(0); } 100% { transform: rotate(0); }
        }

        /* Animasi Centang Memantul */
        .pop-bounce-check { animation: pop-bounce 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) both; }
        @keyframes pop-bounce { 0% { transform: scale(0); } 100% { transform: scale(1); } }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="sidebar-brand">Tugasku</div>
            <nav class="nav flex-column">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-house-door"></i> Beranda</a>
                <a class="nav-link active" href="tasks.php"><i class="bi bi-check2-square"></i> Tugas</a>
                <a class="nav-link" href="jadwal.php"><i class="bi bi-calendar3"></i> Jadwal</a>
                <a class="nav-link" href="aktivitas.php"><i class="bi bi-graph-up-arrow"></i> Aktivitas</a>
                <a class="nav-link" href="profil.php"><i class="bi bi-person"></i> Profil</a>
            </nav>
        </div>
        <a class="btn-logout" href="logout.php"><i class="bi bi-box-arrow-left"></i> Keluar</a>
    </div>

    <div class="main-content">
        <div class="dashboard-panel">
            
            <h2 class="fw-bold text-dark mb-4" style="font-size: 26px; letter-spacing: -0.5px;">Tugas Saya</h2>
            
            <form action="tasks.php" method="GET" id="filterForm">
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <div class="search-container">
                            <i class="bi bi-search search-icon"></i>
    <div class="modal fade modal-notification" id="modalProfileSuccessNotification" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="center-icon-box"><i class="bi bi-check-circle-fill pop-bounce"></i></div>
                <h5 class="fw-bold text-dark mb-2" id="profileNotifTitle" style="font-size: 18px;">Berhasil</h5>
                <p class="text-muted small mb-4" id="profileNotifDesc">Perubahan data akun berhasil diperbarui.</p>
                <button type="button" class="btn py-2.5 w-100 fw-semibold text-white rounded-3" style="background-color: #28a745; font-size: 14px; border: none;" data-bs-dismiss="modal">Selesai</button>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const URLParams = new URLSearchParams(window.location.search);
            if (URLParams.has('pesan')) {
                const pesan = URLParams.get('pesan');
                const titleNode = document.getElementById('profileNotifTitle');
                const descNode = document.getElementById('profileNotifDesc');
                
                if (pesan === 'profile_sukses') {
                    titleNode.innerText = "Foto Diperbarui! ✨";
                    descNode.innerText = "Foto avatar profil ter-update kamu sukses disimpan ke dalam database sistem.";
                    new bootstrap.Modal(document.getElementById('modalProfileSuccessNotification')).show();
                } else if (pesan === 'notif_sukses') {
                    titleNode.innerText = "Setelan Disimpan! ⏰";
                    descNode.innerText = "Konfigurasi teks dan sakelar pemicu notifikasi kustom berhasil diamankan.";
                    new bootstrap.Modal(document.getElementById('modalProfileSuccessNotification')).show();
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

                            <input type="text" name="search" class="form-control search-input" placeholder="Cari tugas Anda..." value="<?= htmlspecialchars($search); ?>" onchange="document.getElementById('filterForm').submit()">
                        </div>
                    </div>
                    <div class="col-md-12 d-flex gap-2 flex-wrap">
                        <select name="category" class="form-select filter-select" onchange="document.getElementById('filterForm').submit()">
                            <option value="All Categories" <?= $category == 'All Categories' ? 'selected' : ''; ?>>Semua Kategori</option>
                            <option value="Academic" <?= $category == 'Academic' ? 'selected' : ''; ?>>Akademik</option>
                            <option value="Design" <?= $category == 'Design' ? 'selected' : ''; ?>>Desain</option>
                            <option value="Study" <?= $category == 'Study' ? 'selected' : ''; ?>>Belajar</option>
                            <option value="Meeting" <?= $category == 'Meeting' ? 'selected' : ''; ?>>Rapat</option>
                        </select>

                        <select name="priority" class="form-select filter-select" onchange="document.getElementById('filterForm').submit()">
                            <option value="All Priorities" <?= $priority == 'All Priorities' ? 'selected' : ''; ?>>Semua Prioritas</option>
                            <option value="High" <?= $priority == 'High' ? 'selected' : ''; ?>>Tinggi</option>
                            <option value="Medium" <?= $priority == 'Medium' ? 'selected' : ''; ?>>Sedang</option>
                            <option value="Low" <?= $priority == 'Low' ? 'selected' : ''; ?>>Rendah</option>
                        </select>

                        <select name="status" class="form-select filter-select" onchange="document.getElementById('filterForm').submit()">
                            <option value="All Status" <?= $status == 'All Status' ? 'selected' : ''; ?>>Semua Status</option>
                            <option value="Pending" <?= $status == 'Pending' ? 'selected' : ''; ?>>Tertunda</option>
                            <option value="Completed" <?= $status == 'Completed' ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                </div>
            </form>

            <div class="mt-4">
                <?php if (mysqli_num_rows($result) == 0): ?>
                    <div class="text-center py-5" style="border: 1px solid #f0f0f0; border-radius: 16px; background-color: #fafafa; margin-top: 50px;">
                        <p class="text-muted m-0" style="font-size: 14px;">Tidak ada tugas ditemukan</p>
                    </div>
                <?php else: ?>
                    <?php while($task = mysqli_fetch_assoc($result)): ?>
                        <div class="task-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1 <?= $task['status'] == 'Completed' ? 'text-decoration-line-through text-muted' : 'text-dark'; ?>" style="font-size: 16px;"><?= htmlspecialchars($task['title']); ?></h5>
                                <p class="text-muted small mb-2" style="max-width: 500px;"><?= htmlspecialchars($task['description']); ?></p>
                                <div class="d-flex gap-3 align-items-center flex-wrap">
                                    <span class="badge bg-light text-dark border" style="font-size: 11px; padding: 5px 8px;"><?= $task['category']; ?></span>
                                    <span class="badge badge-priority bg-<?= strtolower($task['priority']); ?>"><?= $task['priority']; ?></span>
                                    <span class="text-muted" style="font-size: 11px;"><i class="bi bi-clock me-1"></i> Batas Waktu: <?= date('d M Y, H:i', strtotime($task['deadline'])); ?></span>
                                    
                                    <?php if($task['status'] == 'Pending'): ?>
                                        <?php if(isset($task['remind_me']) && $task['remind_me'] != "Don't remind"): ?>
                                            <span class="text-success fw-medium reminder-clickable" 
                                                  style="font-size: 11px; background-color: #eafaf1; padding: 4px 10px; border-radius: 6px; cursor: pointer;"
                                                  data-title="<?= htmlspecialchars($task['title']); ?>"
                                                  data-deadline="<?= date('d F Y [H:i]', strtotime($task['deadline'])); ?>"
                                                  data-remind="<?= $task['remind_me']; ?>"
                                                  onclick="jalankanAlertReminder(this)">
                                                <i class="bi bi-bell-fill me-1 text-success"></i> Pengingat Aktif (<?= $task['remind_me']; ?>)
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-primary fw-medium reminder-clickable" 
                                              style="font-size: 11px; background-color: #e8f0fe; padding: 4px 10px; border-radius: 6px; cursor: pointer;"
                                              data-title="<?= htmlspecialchars($task['title']); ?>"
                                              onclick="jalankanAlertTugasSelesai(this)">
                                            <i class="bi bi-check-circle-fill me-1 text-primary"></i> Tugas Selesai
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <?php if($task['status'] == 'Pending'): ?>
                                    <a href="proses-task.php?action=complete&id=<?= $task['id']; ?>" class="btn btn-sm btn-outline-success rounded-3"><i class="bi bi-check-lg"></i></a>
                                <?php else: ?>
                                    <a href="proses-task.php?action=pending&id=<?= $task['id']; ?>" class="btn btn-sm btn-success rounded-3"><i class="bi bi-arrow-counterclockwise"></i></a>
                                <?php endif; ?>

                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3" 
                                        data-bs-toggle="offcanvas" 
                                        data-bs-target="#offcanvasEditTask"
                                        data-bs-id="<?= $task['id']; ?>"
                                        data-bs-title="<?= htmlspecialchars($task['title']); ?>"
                                        data-bs-description="<?= htmlspecialchars($task['description']); ?>"
                                        data-bs-category="<?= $task['category']; ?>"
                                        data-bs-priority="<?= $task['priority']; ?>"
                                        data-bs-deadline="<?= date('Y-m-d\TH:i', strtotime($task['deadline'])); ?>"
                                        data-bs-remind="<?= $task['remind_me']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDeleteConfirm"
                                        data-bs-id="<?= $task['id']; ?>"
                                        data-bs-title="<?= htmlspecialchars($task['title']); ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>

            <button class="btn-fab" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTask">
                <i class="bi bi-plus-lg"></i>
            </button>

        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasTask" style="width: 400px; border-left: none;">
        <div class="offcanvas-header p-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" style="font-size: 18px;">Buat Tugas Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4 pt-2">
            <form action="proses-task.php?action=create" method="POST">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" placeholder="Judul tugas" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi tugas"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-select" required>
                        <option value="" disabled selected hidden>Pilih kategori</option>
                        <option value="Academic">Akademik</option>
                        <option value="Design">Desain</option>
                        <option value="Study">Belajar</option>
                        <option value="Meeting">Rapat</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block">Prioritas</label>
                    <div class="btn-group priority-group w-100" role="group">
                        <input type="radio" class="btn-check" name="priority" id="prioLow" value="Low">
                        <label class="btn btn-outline-light flex-fill" for="prioLow">Rendah</label>
                        <input type="radio" class="btn-check" name="priority" id="prioMed" value="Medium" checked>
                        <label class="btn btn-outline-light flex-fill" for="prioMed">Sedang</label>
                        <input type="radio" class="btn-check" name="priority" id="prioHigh" value="High">
                        <label class="btn btn-outline-light flex-fill" for="prioHigh">Tinggi</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Batas Waktu</label>
                    <input type="datetime-local" name="deadline" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Ingatkan saya</label>
                    <select name="remind_me" class="form-select">
                        <option value="1 day before">1 hari sebelum</option>
                        <option value="1 hour before">1 jam sebelum</option>
                        <option value="Don't remind">Jangan ingatkan</option>
                    </select>
                </div>
                <button type="submit" name="save_task" class="btn w-100 py-2 fw-medium" style="background-color: #4fa3a5; color: white; border-radius: 10px;">Buat Tugas</button>
            </form>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditTask" style="width: 400px; border-left: none;">
        <div class="offcanvas-header p-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" style="font-size: 18px;">Edit Data Tugas</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4 pt-2">
            <form action="proses-task.php?action=update" method="POST">
                <input type="hidden" name="id" id="editId">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" id="editTitle" class="form-control" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" id="editDescription" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" id="editCategory" class="form-select" required>
                        <option value="Academic">Akademik</option>
                        <option value="Design">Desain</option>
                        <option value="Study">Belajar</option>
                        <option value="Meeting">Rapat</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block">Prioritas</label>
                    <div class="btn-group priority-group w-100" role="group">
                        <input type="radio" class="btn-check" name="priority" id="editPrioLow" value="Low">
                        <label class="btn btn-outline-light flex-fill" for="editPrioLow">Rendah</label>
                        <input type="radio" class="btn-check" name="priority" id="editPrioMed" value="Medium">
                        <label class="btn btn-outline-light flex-fill" for="editPrioMed">Sedang</label>
                        <input type="radio" class="btn-check" name="priority" id="editPrioHigh" value="High">
                        <label class="btn btn-outline-light flex-fill" for="editPrioHigh">Tinggi</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Batas Waktu</label>
                    <input type="datetime-local" name="deadline" id="editDeadline" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Ingatkan saya</label>
                    <select name="remind_me" id="editRemind" class="form-select">
                        <option value="1 day before">1 hari sebelum</option>
                        <option value="1 hour before">1 jam sebelum</option>
                        <option value="Don't remind">Jangan ingatkan</option>
                    </select>
                </div>
                <button type="submit" name="update_task" class="btn w-100 py-2 fw-medium" style="background-color: #4fa3a5; color: white; border-radius: 10px;">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <div class="modal fade modal-notification" id="modalReminderAlert" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="reminder-icon-box"><i class="bi bi-bell-fill bell-active-ring"></i></div>
                <h5 class="fw-bold text-dark mb-1" id="notifType">Pengingat Aktif</h5>
                <p class="text-muted small mb-4">Tugas <strong class="text-dark" id="notifTitle">"Tugas"</strong> memiliki batas tenggat waktu pengerjaan pada:</p>
                <div class="p-3 mb-4 rounded-3 fw-bold" style="background-color: rgba(79, 163, 165, 0.08); color: #4fa3a5; font-size: 14px; border: 1px dashed rgba(79, 163, 165, 0.3);">
                    <i class="bi bi-calendar-check me-2"></i><span id="notifDeadline">Tanggal Batas Waktu</span>
                </div>
                <button type="button" class="btn py-2.5 w-100 fw-semibold text-white rounded-3" style="background-color: #4fa3a5; font-size: 14px; border: none;" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>

    <div class="modal fade modal-notification" id="modalCompleteSuccess" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="success-icon-box"><i class="bi bi-check-circle-fill pop-bounce-check"></i></div>
                <h5 class="fw-bold text-dark mb-2" style="font-size: 18px;">Good Job! Tugas Selesai 🎉</h5>
                <p class="text-muted small mb-4 px-2" style="line-height: 1.5;">Luar biasa! Satu tanggung jawab kuliahmu telah terselesaikan dengan baik. Tetap konsisten dan semangat ya!</p>
                <button type="button" class="btn py-2.5 w-100 fw-semibold text-white rounded-3" style="background-color: #28a745; font-size: 14px; border: none;" data-bs-dismiss="modal">Mantap, Lanjutkan</button>
            </div>
        </div>
    </div>

    <div class="modal fade modal-notification" id="modalTaskArchiveDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="archive-icon-box"><i class="bi bi-archive-fill pop-bounce-check"></i></div>
                <h5 class="fw-bold text-dark mb-1" style="font-size: 18px;">Tugas Selesai</h5>
                <p class="text-primary small fw-semibold mb-3" style="background-color: #e8f0fe; display: inline-block; padding: 3px 12px; border-radius: 20px;">Status: Verified Selesai</p>
                <p class="text-muted small mb-4 px-2" style="line-height: 1.5;">Tugas <strong class="text-dark" id="archiveTargetTitle">"Tugas"</strong> ini telah berhasil dikerjakan dengan sukses dan telah masuk ke dalam rekam aktivitas positif kuliahmu.</p>
                <button type="button" class="btn py-2.5 w-100 fw-semibold text-white rounded-3" style="background-color: #0d6efd; font-size: 14px; border: none;" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>

    <div class="modal fade modal-notification" id="modalDeleteConfirm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="delete-icon-box">
                    <i class="bi bi-trash3-fill pop-bounce-check"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2" style="font-size: 18px;">Hapus Tugas Ini?</h5>
                <p class="text-muted small mb-4 px-2" style="line-height: 1.5;">Apakah kamu yakin ingin menghapus tugas <strong class="text-danger" id="deleteTargetTitle">"Tugas"</strong>? Data ini akan hilang selamanya dari database.</p>
                
                <div class="d-flex gap-2">
                    <button type="button" class="btn py-2.5 w-50 fw-semibold btn-light rounded-3" style="font-size: 14px; color: #495057;" data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="btnConfirmDeleteAction" class="btn py-2.5 w-50 fw-semibold text-white rounded-3" style="background-color: #dc3545; font-size: 14px; border: none; box-shadow: 0 4px 12px rgba(220,53,69,0.25);">Ya, Hapus</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 1. Fungsi Pemicu Alert Reminder (Tugas Pending)
        function jalankanAlertReminder(elemen) {
            const judul = elemen.getAttribute('data-title');
            const batasWaktu = elemen.getAttribute('data-deadline');
            const opsiPengingat = elemen.getAttribute('data-remind');
            
            document.getElementById('notifTitle').innerText = '"' + judul + '"';
            document.getElementById('notifDeadline').innerText = batasWaktu;
            document.getElementById('notifType').innerText = "Pengingat: " + opsiPengingat;
            
            const objekModal = new bootstrap.Modal(document.getElementById('modalReminderAlert'));
            objekModal.show();
        }

        // 2. Fungsi Pemicu Info Tugas Selesai (Tugas Completed)
        function jalankanAlertTugasSelesai(elemen) {
            const judul = elemen.getAttribute('data-title');
            document.getElementById('archiveTargetTitle').innerText = '"' + judul + '"';
            const objekModal = new bootstrap.Modal(document.getElementById('modalTaskArchiveDetail'));
            objekModal.show();
        }

        // 3. LOGIKA BARU: Passing ID dan Judul Tugas Khusus untuk Modal Hapus Data
        const modalHapusData = document.getElementById('modalDeleteConfirm');
        if (modalHapusData) {
            modalHapusData.addEventListener('show.bs.modal', event => {
                const tombolPemicu = event.relatedTarget; // Menangkap tombol trash merah mana yang di-klik
                const idTugas = tombolPemicu.getAttribute('data-bs-id');
                const judulTugas = tombolPemicu.getAttribute('data-bs-title');

                // Tembakkan nama judul ke dalam paragraf teks modal
                document.getElementById('deleteTargetTitle').innerText = '"' + judulTugas + '"';
                
                // Rakit tautan dinamis untuk mengeksekusi penghapusan ke proses-task.php
                document.getElementById('btnConfirmDeleteAction').setAttribute('href', 'proses-task.php?action=delete&id=' + idTugas);
            });
        }

        // 4. Event Drawer Edit Data lama
        const offcanvasEdit = document.getElementById('offcanvasEditTask');
        if (offcanvasEdit) {
            offcanvasEdit.addEventListener('show.bs.offcanvas', event => {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-bs-id');
                const title = button.getAttribute('data-bs-title');
                const desc = button.getAttribute('data-bs-description');
                const cat = button.getAttribute('data-bs-category');
                const prio = button.getAttribute('data-bs-priority');
                const deadline = button.getAttribute('data-bs-deadline');
                const remind = button.getAttribute('data-bs-remind');

                document.getElementById('editId').value = id;
                document.getElementById('editTitle').value = title;
                document.getElementById('editDescription').value = desc;
                document.getElementById('editCategory').value = cat;
                document.getElementById('editDeadline').value = deadline;
                document.getElementById('editRemind').value = remind;

                document.getElementById('editPrioLow').checked = (prio === 'Low');
                document.getElementById('editPrioMed').checked = (prio === 'Medium');
                document.getElementById('editPrioHigh').checked = (prio === 'High');
            });
        }

        // 5. Deteksi Otomatis Sinyal Selesai Tugas dari PHP
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'complete_sukses'): ?>
            window.addEventListener('DOMContentLoaded', () => {
                const modalSukses = new bootstrap.Modal(document.getElementById('modalCompleteSuccess'));
                modalSukses.show();
            });
        <?php endif; ?>
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>