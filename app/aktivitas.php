<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil riwayat log aktivitas, urutkan dari yang paling baru/hangat dilakukan
$query_log = mysqli_query($koneksi, "SELECT * FROM activity_logs WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugasku - Activity Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background-color: #ffffff; border-right: 1px solid #f0f0f0; padding: 30px 24px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-brand { font-size: 22px; font-weight: 700; color: #1a1a1a; letter-spacing: -0.5px; margin-bottom: 40px; padding-left: 12px; }
        .sidebar .nav-link { font-size: 14px; font-weight: 500; color: #6c757d; padding: 12px 16px; border-radius: 10px; margin-bottom: 6px; display: flex; align-items: center; gap: 12px; transition: all 0.2s ease; text-decoration: none; }
        .sidebar .nav-link:hover { color: #4fa3a5; background-color: #f8fbfb; }
        .sidebar .nav-link.active { background-color: rgba(79, 163, 165, 0.08); color: #4fa3a5 !important; border: 1px solid rgba(79, 163, 165, 0.3); }
        .btn-logout { color: #dc3545; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 12px; padding: 12px 16px; }

        /* Content area */
        .main-content { margin-left: 260px; padding: 40px; }
        .dashboard-panel { background-color: #ffffff; border: 1px solid #f0f0f0; border-radius: 20px; padding: 40px; min-height: 85vh; }
        
        /* MODERN INTERACTIVE TIMELINE DESIGN */
        .timeline-wrapper { position: relative; padding-left: 34px; margin-top: 20px; }
        /* Garis Vertikal Utama Timeline */
        .timeline-wrapper::before { content: ''; position: absolute; left: 15px; top: 8px; width: 2px; height: 95%; background-color: #f1f3f5; }
        
        .timeline-node { position: relative; margin-bottom: 32px; transition: all 0.2s ease; }
        
        /* Glowing Accent Icon Circle Badges */
        .node-icon-box { position: absolute; left: -34px; top: 2px; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; background-color: #ffffff; border: 2px solid #dcdcdc; box-shadow: 0 3px 10px rgba(0,0,0,0.02); z-index: 5; }
        
        /* Pewarnaan Kategori Log */
        .node-primary { border-color: #0d6efd; color: #0d6efd; background-color: rgba(13,110,253,0.06); }
        .node-secondary { border-color: #6c757d; color: #6c757d; background-color: rgba(108,117,125,0.06); }
        .node-success { border-color: #28a745; color: #28a745; background-color: rgba(40,167,69,0.06); }
        .node-warning { border-color: #ffc107; color: #d39e00; background-color: rgba(255,193,7,0.06); }
        .node-danger { border-color: #dc3545; color: #dc3545; background-color: rgba(220,53,69,0.06); }
        .node-info { border-color: #4fa3a5; color: #4fa3a5; background-color: rgba(79,163,165,0.06); }
        
        /* Log Content Bubble Text Card */
        .node-content-card { background: #ffffff; border: 1px solid #f3f4f6; border-radius: 14px; padding: 16px 20px; transition: all 0.2s ease-in-out; }
        .node-content-card:hover { border-color: #e2e8f0; background-color: #fafafa; transform: translateX(3px); }
        
        .node-header-title { font-size: 15px; font-weight: 700; color: #1a1a1a; margin-bottom: 2px; }
        .node-desc-text { font-size: 13px; color: #6c757d; margin-bottom: 6px; }
        .node-time-stamp { font-size: 11px; color: #a0a0a0; font-weight: 500; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="sidebar-brand">Tugasku</div>
            <nav class="nav flex-column">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-house-door"></i> Home</a>
                <a class="nav-link" href="tasks.php"><i class="bi bi-check2-square"></i> Tasks</a>
                <a class="nav-link" href="jadwal.php"><i class="bi bi-calendar3"></i> Schedule</a>
                <a class="nav-link active" href="aktivitas.php"><i class="bi bi-graph-up-arrow"></i> Activity</a>
                <a class="nav-link" href="profil.php"><i class="bi bi-person"></i> Profile</a>
            </nav>
        </div>
        <a class="btn-logout" href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="dashboard-panel">
            <h2 class="fw-bold text-dark mb-4" style="font-size: 26px; letter-spacing: -0.5px;">Activity Log</h2>
            
            <?php if (mysqli_num_rows($query_log) == 0): ?>
                <div class="text-center py-5" style="border: 1px solid #f0f0f0; border-radius: 16px; background-color: #fafafa; margin-top: 50px;">
                    <p class="text-muted m-0" style="font-size: 14px;">No activities yet</p>
                </div>
            <?php else: ?>
                <div class="timeline-wrapper">
                    <?php while ($log = mysqli_fetch_assoc($query_log)): ?>
                        <div class="timeline-node">
                            <div class="node-icon-box node-<?= $log['color']; ?>">
                                <i class="bi <?= $log['icon']; ?>"></i>
                            </div>
                            <div class="node-content-card">
                                <div class="node-header-title"><?= htmlspecialchars($log['activity_type']); ?></div>
                                <div class="node-desc-text"><?= htmlspecialchars($log['description']); ?></div>
                                <div class="node-time-stamp">
                                    <i class="bi bi-clock me-1"></i> 
                                    <?= date('d M Y • H:i', strtotime($log['created_at'])); ?> WITA
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>