<?php
session_start();
include 'koneksi.php'; // Hubungkan dengan koneksi database

// Proteksi halaman: jika belum login, tendang kembali ke login.php
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$user_id = $_SESSION['user_id'];

// PERBAIKAN: Ambil preferensi pengaturan notifikasi ter-update langsung dari database users
$query_user_config = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$user_id'");
$user_config = mysqli_fetch_assoc($query_user_config);

// 1. Mengambil nama depan saja untuk sapaan hangat (Good morning, ian)
$fullname = $_SESSION['fullname'];
$firstname = explode(' ', trim($fullname))[0];

// 2. QUERY HITUNG TASK OVERVIEW (Dinamis dari Database)
$query_done = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tasks WHERE user_id = '$user_id' AND status = 'Completed'");
$data_done = mysqli_fetch_assoc($query_done);
$total_done = $data_done['total'];

$query_remaining = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tasks WHERE user_id = '$user_id' AND status = 'Pending'");
$data_remaining = mysqli_fetch_assoc($query_remaining);
$total_remaining = $data_remaining['total'];

// LOGIKA TAMBAHAN INDIKATOR: Hitung tingkat penyelesaian tugas mahasiswa secara otomatis
$total_tugas_kalkulasi = $total_done + $total_remaining;
$persentase_rate = ($total_tugas_kalkulasi > 0) ? round(($total_done / $total_tugas_kalkulasi) * 100) : 0;

// 3. QUERY AMBIL TUGAS MENDESAK (Urgent Tasks - Urut berdasarkan deadline terdekat)
$query_urgent = mysqli_query($koneksi, "SELECT * FROM tasks WHERE user_id = '$user_id' AND status = 'Pending' ORDER BY deadline ASC LIMIT 2");

// Ambil data satu tugas paling mendesak teratas khusus untuk isi lampiran notifikasi jika diaktifkan
$query_top_urgent = mysqli_query($koneksi, "SELECT * FROM tasks WHERE user_id = '$user_id' AND status = 'Pending' ORDER BY deadline ASC LIMIT 1");
$top_task = mysqli_fetch_assoc($query_top_urgent);

// Skrip Tanggal Otomatis Bahasa Indonesia untuk Header Greeting
function tanggal_indonesia() {
    $hari = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    $num_hari = date('N');
    $num_bulan = date('n');
    
    return $hari[$num_hari] . ', ' . date('j') . ' ' . $bulan[$num_bulan] . ' ' . date('Y');
}

// 4. LOGIKA BARU: GENERATOR KALENDER 5 HARI OTOMATIS (Mulai dari Hari Ini)
$kalender_dinamis = [];
$singkatan_hari = [
    'Sun' => 'Min', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab',
    'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab'
];

for ($i = 0; $i < 5; $i++) {
    // Tambah hari secara bertahap mulai dari +0 hari (hari ini), +1 hari (besok), dst.
    $timestamp_target = strtotime("+$i days");
    
    $kalender_dinamis[] = [
        'nama_hari' => $singkatan_hari[date('D', $timestamp_target)], // Mengubah 'Tue' jadi 'Sel'
        'angka_hari'=> date('j', $timestamp_target),                 // Mengambil angka tanggal (1-31)
        'is_hari_ini' => ($i === 0)                                   // Hari pertama (+0) otomatis jadi hari ini
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugasku - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7fafb; min-height: 100vh; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background-color: #ffffff; border-right: 1px solid #f0f0f0; padding: 30px 24px; display: flex; flex-direction: column; justify-content: space-between; z-index: 100; }
        .sidebar-brand { font-size: 22px; font-weight: 700; color: #1a1a1a; letter-spacing: -0.5px; margin-bottom: 40px; padding-left: 12px; }
        .sidebar .nav-link { font-size: 14px; font-weight: 500; color: #6c757d; padding: 12px 16px; border-radius: 10px; margin-bottom: 6px; display: flex; align-items: center; gap: 12px; transition: all 0.2s ease; border: 1px solid transparent; text-decoration: none; }
        .sidebar .nav-link:hover { color: #4fa3a5; background-color: #f8fbfb; }
        .sidebar .nav-link.active { background-color: rgba(79, 163, 165, 0.08); color: #4fa3a5 !important; border: 1px solid rgba(79, 163, 165, 0.3); }
        .btn-logout { color: #dc3545; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 12px; padding: 12px 16px; transition: all 0.2s ease; }
        .btn-logout:hover { background-color: #fff5f5; border-radius: 10px; }

        /* Main Content layout dengan Efek Animasi Meluncur Lembut saat Halaman Terbuka */
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .dashboard-panel { background-color: #ffffff; border: 1px solid #eeeff1; border-radius: 24px; padding: 40px; box-shadow: 0 10px 35px rgba(0, 0, 0, 0.015); animation: meluncurAtas 0.6s cubic-bezier(0.16, 1, 0.3, 1) both; }
        
        @keyframes meluncurAtas {
            0% { opacity: 0; transform: translateY(24px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .greeting-title { font-size: 28px; font-weight: 700; color: #1a1a1a; letter-spacing: -0.5px; }
        .meta-text { font-size: 13px; color: #8c8c8c; margin: 0; display: flex; align-items: center; gap: 6px; }
        
        /* Notification Bell Modern Ringing Hover */
        .notification-bell { width: 42px; height: 42px; border-radius: 50%; border: 1px solid #eef0f2; display: flex; align-items: center; justify-content: center; color: #495057; position: relative; cursor: pointer; transition: all 0.25s ease; }
        .notification-bell:hover { background-color: #ffffff; transform: scale(1.06); color: #4fa3a5; border-color: rgba(79, 163, 165, 0.3); box-shadow: 0 4px 12px rgba(79,163,165,0.12); animation: getarLonceng 0.5s ease-in-out; }
        .notification-badge { position: absolute; top: 10px; right: 12px; width: 7px; height: 7px; background-color: #dc3545; border-radius: 50%; }
        
        @keyframes getarLonceng {
            0%, 100% { transform: rotate(0); } 25% { transform: rotate(12deg); } 75% { transform: rotate(-12deg); }
        }

        .content-section-title { font-size: 14.5px; font-weight: 700; color: #1a1a1a; margin-bottom: 16px; letter-spacing: -0.1px; display: flex; align-items: center; gap: 8px; }
        
        /* TASK OVERVIEW GAYA PREMIUM GLASSMORPHISM */
        .section-box { border: 1px solid #f0f0f0; border-radius: 18px; padding: 24px; background: linear-gradient(135deg, #fafafa 0%, #f6f8f8 100%); position: relative; }
        .overview-number { font-size: 24px; font-weight: 700; color: #1a1a1a; width: 28px; display: inline-block; transition: transform 0.2s; }
        .overview-text { font-size: 14px; color: #6c757d; font-weight: 500; }
        
        /* Komponen Animasi Tambahan: Completion Rate Progress Bar */
        .progress-rate-container { display: flex; align-items: center; justify-content: space-between; gap: 16px; border-top: 1px dashed #e2e8f0; margin-top: 18px; padding-top: 16px; }
        .bar-track-base { flex-grow: 1; height: 6px; background-color: #eef1f2; border-radius: 10px; overflow: hidden; position: relative; }
        .bar-fill-dynamic { height: 100%; background-color: #4fa3a5; border-radius: 10px; transition: width 1.2s cubic-bezier(0.4, 0, 0.2, 1); }

        /* URGENT ITEMS INTERAKTIF DENGAN EMERGENY LIGHT PULSE */
        .urgent-item { border: 1px solid #f0f0f0; background: #ffffff; border-radius: 14px; padding: 16px 20px; margin-bottom: 12px; text-align: left; transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1); border-left: 4px solid #dc3545; }
        .urgent-item:hover { transform: scale(1.01) translateX(3px); border-color: rgba(220, 53, 69, 0.2); box-shadow: 0 6px 18px rgba(0,0,0,0.02); }
        
        /* Sinyal detak cahaya merah penanda darurat tugas kuliah */
        .emergency-pulse-glow { width: 8px; height: 8px; background-color: #dc3545; border-radius: 50%; display: inline-block; position: relative; margin-right: 8px; }
        .emergency-pulse-glow::after { content: ''; width: 100%; height: 100%; background-color: #dc3545; border-radius: 50%; position: absolute; top: 0; left: 0; animation: denyutSinyal 1.6s infinite ease-in-out; }
        @keyframes denyutSinyal { 0% { transform: scale(1); opacity: 0.6; } 100% { transform: scale(3); opacity: 0; } }

        /* KALENDER STRIP KINETIK TRANSISI */
        .calendar-strip { display: flex; gap: 12px; }
        .calendar-card { width: 58px; height: 70px; border-radius: 12px; border: 1px solid #e8e8e8; background-color: #ffffff; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 13px; font-weight: 500; color: #a0a0a0; text-decoration: none !important; transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); cursor: pointer; }
        .calendar-card:hover { transform: translateY(-4px); border-color: #4fa3a5; color: #4fa3a5; box-shadow: 0 5px 14px rgba(79, 163, 165, 0.08); }
        .calendar-card.active { background: linear-gradient(135deg, #4fa3a5 0%, #3d8082 100%); color: #ffffff !important; border-color: #4fa3a5; font-weight: 600; box-shadow: 0 6px 16px rgba(79, 163, 165, 0.28); }
        .calendar-card.active:hover { box-shadow: 0 6px 18px rgba(79, 163, 165, 0.35); color: #ffffff !important; }
        .calendar-card .day-name { font-size: 11px; margin-bottom: 4px; font-weight: 600; }
        .calendar-card .day-num { font-size: 15px; }

        /* STYLING NOTIFIKASI MODERN & PREMIUM (STANDAR PROFIL) */
        .modal-notification .modal-content { border-radius: 24px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
        .reminder-icon-box { width: 74px; height: 74px; background-color: rgba(79, 163, 165, 0.1); color: #4fa3a5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 10px auto 20px; }
        .bell-active-ring { animation: ring-animation 2.5s ease infinite; transform-origin: 50% 0%; }
        @keyframes ring-animation { 0%, 100% { transform: rotate(0); } 4% { transform: rotate(15deg); } 8% { transform: rotate(-15deg); } 12% { transform: rotate(12deg); } 16% { transform: rotate(-12deg); } 20% { transform: rotate(0); } }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div>
            <div class="sidebar-brand">Tugasku</div>
            <nav class="nav flex-column">
                <a class="nav-link active" href="dashboard.php"><i class="bi bi-house-door"></i> Home</a>
                <a class="nav-link" href="tasks.php"><i class="bi bi-check2-square"></i> Tasks</a>
                <a class="nav-link" href="jadwal.php"><i class="bi bi-calendar3"></i> Schedule</a>
                <a class="nav-link" href="aktivitas.php"><i class="bi bi-graph-up-arrow"></i> Activity</a>
                <a class="nav-link" href="profil.php"><i class="bi bi-person"></i> Profile</a>
            </nav>
        </div>
        <a class="btn-logout" href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <!-- MAIN CONTENT AREA -->
    <div class="main-content">
        <div class="dashboard-panel">
            
            <!-- ROW 1: HEADER GREETING -->
            <div class="d-flex justify-content-between align-items-start mb-5">
                <div>
                    <h2 class="greeting-title mb-1">Good morning, <?= htmlspecialchars(strtolower($firstname)); ?></h2>
                    <p class="meta-text fw-medium"><i class="bi bi-calendar3 text-secondary" style="font-size:12px;"></i> <?= tanggal_indonesia(); ?> • <?= date('H:i'); ?></p>
                    <p class="meta-text text-muted mt-1" style="font-size: 11px;">Login location time: Asia/Makassar</p>
                </div>
                <!-- PERBAIKAN: Fungsi klik ditambahkan pada elemen bel untuk memicu modal interaktif -->
                <div class="notification-bell" onclick="bukaModalReminderManual()">
                    <i class="bi bi-bell"></i>
                    <?php if ($total_remaining > 0): ?>
                        <div class="notification-badge"></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ROW 2: TASK OVERVIEW (DENGAN PENAMBAHAN COMPLETION PROGRESS BAR RATE) -->
            <div class="mb-5">
                <h4 class="content-section-title"><i class="bi bi-grid-1x2 text-secondary" style="font-size:14px;"></i> Task Overview</h4>
                <div class="section-box">
                    <div class="mb-3 d-flex align-items-center gap-2">
                        <span class="overview-number" style="color: #4fa3a5;"><?= $total_done; ?></span>
                        <span class="overview-text">Done</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="overview-number"><?= $total_remaining; ?></span>
                        <span class="overview-text">Remaining</span>
                    </div>
                    
                    <!-- INDIKATOR PREMIUM BARU: Progress Bar Beranimasi Mengikuti Hitungan Logika Database -->
                    <div class="progress-rate-container">
                        <span class="text-muted fw-semibold" style="font-size: 12.5px;">Completion Rate</span>
                        <div class="bar-track-base">
                            <div class="bar-fill-dynamic" style="width: <?= $persentase_rate; ?>%"></div>
                        </div>
                        <span class="fw-bold" style="color: #4fa3a5; font-size: 13.5px;"><?= $persentase_rate; ?>%</span>
                    </div>
                </div>
            </div>

            <!-- ROW 3: URGENT TASKS (DENGAN PENAMBAHAN EMERGENCY PULSE LIGHT) -->
            <div class="mb-5">
                <h4 class="content-section-title"><i class="bi bi-lightning-charge text-danger" style="font-size:14px;"></i> Urgent Tasks & Reminders</h4>
                <div class="section-box text-center py-3">
                    <?php if (mysqli_num_rows($query_urgent) == 0): ?>
                        <p class="text-muted m-0 py-2" style="font-size: 14px; font-weight: 400;"><i class="bi bi-shield-check text-success me-2"></i>No urgent tasks at the moment</p>
                    <?php else: ?>
                        <?php while($urgent = mysqli_fetch_assoc($query_urgent)): ?>
                            <div class="urgent-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">
                                        <!-- INDIKATOR PREMIUM BARU: Detak Lampu Cahaya Merah Sifat Darurat -->
                                        <span class="emergency-pulse-glow"></span><?= htmlspecialchars($urgent['title']); ?>
                                    </h6>
                                    <span class="text-muted" style="font-size: 12px;"><i class="bi bi-clock me-1" style="font-size:11px;"></i> Deadline: <?= date('d M Y, H:i', strtotime($urgent['deadline'])); ?></span>
                                </div>
                                <span class="badge bg-light text-dark border" style="font-size: 11px; padding: 6px 10px; border-radius:8px; font-weight:500;"><?= $urgent['category']; ?></span>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ROW 4: LOGIN DAY SCHEDULE (SUDAH OTOMATIS DAN REAL-TIME) -->
            <div>
                <h4 class="content-section-title"><i class="bi bi-calendar-week text-secondary" style="font-size:14px;"></i> Login Day Schedule</h4>
                <div class="calendar-strip">
                    
                    <!-- PROSES LOOPING CETAK TANGGAL DARI HARI INI SECARA OTOMATIS -->
                    <?php foreach ($kalender_dinamis as $hari): ?>
                        <a href="jadwal.php" class="calendar-card <?= $hari['is_hari_ini'] ? 'active' : ''; ?>">
                            <span class="day-name"><?= $hari['nama_hari']; ?></span>
                            <span class="day-num"><?= $hari['angka_hari']; ?></span>
                        </a>
                    <?php endforeach; ?>

                </div>
            </div>

        </div>
    </div>

    <!-- KOMPONEN BARU: WIDGET MODAL POP-UP REMINDER PREMIUM (DARI CONFIG PROFIL) -->
    <div class="modal fade modal-notification" id="modalDashboardReminder" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="reminder-icon-box">
                    <i class="bi bi-bell-fill bell-active-ring"></i>
                </div>
                <!-- Judul Pop-up Dinamis -->
                <h5 class="fw-bold text-dark mb-2" style="font-size: 18px;"><?= htmlspecialchars($user_config['notif_title']); ?></h5>
                
                <!-- Pesan Motivasi Dinamis -->
                <p class="text-muted small mb-3 px-2" style="line-height: 1.5;"><?= htmlspecialchars($user_config['notif_message']); ?></p>
                
                <!-- Blok Detail Lampiran Bersyarat (Show Description & Show Deadline) -->
                <?php if ($top_task): ?>
                    <?php if ($user_config['show_desc'] == 1 || $user_config['show_deadline'] == 1): ?>
                        <div class="p-3 text-start rounded-3 mb-4" style="background-color: rgba(79, 163, 165, 0.05); border: 1px dashed rgba(79, 163, 165, 0.25); font-size: 13px;">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-journal-text me-1"></i> Tugas Terdekat:</div>
                            <div class="text-secondary mb-2" style="font-weight: 500; font-size: 13.5px;">"<?= htmlspecialchars($top_task['title']); ?>"</div>
                            
                            <?php if ($user_config['show_desc'] == 1 && !empty($top_task['description'])): ?>
                                <div class="text-muted small mb-2" style="font-style: italic; line-height: 1.4;">
                                    Detail: <?= htmlspecialchars($top_task['description']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($user_config['show_deadline'] == 1): ?>
                                <div class="fw-bold text-danger" style="font-size: 11.5px;">
                                    <i class="bi bi-alarm me-1"></i> Selesai pada: <?= date('d F Y [H:i]', strtotime($top_task['deadline'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                
                <button type="button" class="btn py-2.5 w-100 fw-semibold text-white rounded-3" style="background-color: #4fa3a5; font-size: 14px; border: none; box-shadow: 0 4px 12px rgba(79,163,165,0.2);" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT WORKFLOW TRIGGER LOGIC -->
    <script>
        // Objek inisialisasi Modal Bootstrap API
        let objekModalDashboard = null;

        window.addEventListener('DOMContentLoaded', () => {
            objekModalDashboard = new bootstrap.Modal(document.getElementById('modalDashboardReminder'));

            // AUTO-TRIGGER ON LOAD: Hanya menembakkan modal otomatis jika diaktifkan (enable_notif == 1) di halaman profil
            <?php if (isset($user_config['enable_notif']) && $user_config['enable_notif'] == 1): ?>
                // Jalankan pop-up otomatis saat mahasiswa mendarat di dashboard utama
                objekModalDashboard.show();
            <?php endif; ?>
        });

        // INTERACTIVE CLICK: Fungsi bel notifikasi manual (tetap meluncurkan modal meskipun auto-trigger dimatikan)
        function bukaModalReminderManual() {
            if (objekModalDashboard) {
                objekModalDashboard.show();
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>