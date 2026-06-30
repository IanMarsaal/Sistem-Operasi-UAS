<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user ter-update dari database
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$user_id'");
$user  = mysqli_fetch_assoc($query);

// Mengambil inisial nama jika user belum mengunggah foto profil
$fullname_fallback = $user['fullname'] ?? 'User';
$initials = strtoupper(substr($fullname_fallback, 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugasku - Profile</title>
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
        .btn-logout-sidebar { color: #dc3545; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 12px; padding: 12px 16px; }

        /* Main Area Layout */
        .main-content { margin-left: 260px; padding: 40px; }
        .dashboard-panel { background-color: #ffffff; border: 1px solid #f0f0f0; border-radius: 20px; padding: 40px; min-height: 85vh; display: flex; flex-direction: column; align-items: center; }
        
        /* Premium Profile Avatar Header Components */
        .avatar-circle-wrapper { width: 100px; height: 100px; border-radius: 50%; background-color: #4fa3a5; color: white; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 700; border: 4px solid #ffffff; box-shadow: 0 8px 20px rgba(79,163,165,0.15); margin-bottom: 12px; position: relative; overflow: hidden; transition: all 0.3s ease; }
        .avatar-image-render { width: 100%; height: 100%; object-fit: cover; }
        .upload-trigger-link { font-size: 12px; color: #4fa3a5; font-weight: 600; text-decoration: none; transition: color 0.2s; cursor: pointer; margin-bottom: 35px; }
        .upload-trigger-link:hover { color: #3f8486; text-decoration: underline; }
        
        /* Information Cards Block Base */
        .profile-info-container { width: 100%; max-width: 640px; }
        .info-field-group { position: relative; border: 1px solid #f0f0f0; border-radius: 14px; padding: 12px 20px; margin-bottom: 12px; background-color: #ffffff; display: flex; align-items: center; gap: 16px; }
        .info-field-icon { font-size: 18px; color: #a0a0a0; width: 24px; text-align: center; }
        .info-label-stack { display: flex; flex-direction: column; }
        .info-stack-caption { font-size: 11px; color: #a0a0a0; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
        .info-stack-value { font-size: 14px; font-weight: 600; color: #1a1a1a; }
        
        /* Action Navigation Rows Buttons */
        .action-row-btn { width: 100%; max-width: 640px; border: 1px solid #f0f0f0; border-radius: 14px; padding: 16px 20px; margin-bottom: 12px; background-color: #ffffff; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s ease; text-decoration: none !important; color: inherit; }
        .action-row-btn:hover { background-color: #fafafa; border-color: #4fa3a5; transform: translateX(3px); }
        .action-row-left-stack { display: flex; align-items: center; gap: 16px; font-size: 14px; font-weight: 600; color: #1a1a1a; }
        .action-row-btn i.bi-chevron-right { color: #c0c0c0; font-size: 14px; transition: transform 0.2s; }
        .action-row-btn:hover i.bi-chevron-right { color: #4fa3a5; transform: translateX(2px); }
        
        /* Industry Standard Form Controls inside Drawers */
        .form-label { font-size: 13px; font-weight: 600; color: #1a1a1a; margin-bottom: 6px; }
        .form-control, .form-select { border-radius: 10px; padding: 11px 14px; border: 1px solid #dcdcdc; font-size: 14px; background-color: #ffffff; }
        .form-control:focus, .form-select:focus { border-color: #4fa3a5; box-shadow: 0 0 0 3px rgba(79,163,165,0.1); }
        
        /* Interactive Micro-animated Switches Custom Setup */
        .form-switch .form-check-input { width: 42px; height: 22px; cursor: pointer; transition: all 0.2s ease; background-color: #e2e8f0; border-color: transparent; }
        .form-switch .form-check-input:checked { background-color: #4fa3a5; border-color: #4fa3a5; }
        
        /* Privacy segmented corporate blocks */
        .privacy-card-segment { border: 1px solid #f1f5f9; border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; background-color: #f8fafc; text-align: left; }
        .privacy-segment-title { font-size: 13px; font-weight: 700; color: #1a1a1a; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; }
        .privacy-segment-desc { font-size: 11.5px; color: #64748b; line-height: 1.5; margin: 0; }
        
        /* Modal Success Alerts Components Layout */
        .modal-notification .modal-content { border-radius: 24px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
        .center-icon-box { width: 74px; height: 74px; background-color: rgba(40, 167, 69, 0.1); color: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 34px; margin: 10px auto 20px; }
        .pop-bounce { animation: pop-bounce 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) both; }
        @keyframes pop-bounce { 0% { transform: scale(0); } 100% { transform: scale(1); } }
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
                <a class="nav-link" href="aktivitas.php"><i class="bi bi-graph-up-arrow"></i> Activity</a>
                <a class="nav-link active" href="profil.php"><i class="bi bi-person"></i> Profile</a>
            </nav>
        </div>
        <a class="btn-logout-sidebar" href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="dashboard-panel">
            
            <div class="avatar-circle-wrapper">
                <?php if(!empty($user['avatar'])): ?>
                    <img src="uploads/<?= $user['avatar']; ?>" class="avatar-image-render" alt="User Avatar">
                <?php else: ?>
                    <?= $initials; ?>
                <?php endif; ?>
            </div>
            
            <a class="upload-trigger-link" data-bs-toggle="offcanvas" data-bs-target="#offcanvasUploadPhoto">Upload Photo</a>
            
            <div class="profile-info-container mb-4">
                <div class="info-field-group">
                    <i class="bi bi-person info-field-icon"></i>
                    <div class="info-label-stack">
                        <span class="info-stack-caption">Full Name</span>
                        <span class="info-stack-value"><?= htmlspecialchars($user['fullname'] ?? '-'); ?></span>
                    </div>
                </div>
                <div class="info-field-group">
                    <i class="bi bi-card-text info-field-icon"></i>
                    <div class="info-label-stack">
                        <span class="info-stack-caption">Student ID (NIM)</span>
                        <span class="info-stack-value"><?= htmlspecialchars($user['username'] ?? $user['nim'] ?? '-'); ?></span>
                    </div>
                </div>
                <div class="info-field-group">
                    <i class="bi bi-envelope info-field-icon"></i>
                    <div class="info-label-stack">
                        <span class="info-stack-caption">Email Address</span>
                        <span class="info-stack-value"><?= htmlspecialchars($user['email'] ?? '-'); ?></span>
                    </div>
                </div>
                <div class="info-field-group">
                    <i class="bi bi-book info-field-icon"></i>
                    <div class="info-label-stack">
                        <span class="info-stack-caption">Study Program</span>
                        <span class="info-stack-value"><?= (!empty($user['prodi']) && $user['prodi'] != '-') ? htmlspecialchars($user['prodi']) : '-'; ?></span>
                    </div>
                </div>
                <div class="info-field-group">
                    <i class="bi bi-building info-field-icon"></i>
                    <div class="info-label-stack">
                        <span class="info-stack-caption">Faculty</span>
                        <span class="info-stack-value"><?= (!empty($user['fakultas']) && $user['fakultas'] != '-') ? htmlspecialchars($user['fakultas']) : '-'; ?></span>
                    </div>
                </div>
            </div>

            <div class="action-row-btn" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNotificationSettings">
                <div class="action-row-left-stack"><i class="bi bi-bell text-secondary fs-5"></i>Notification Settings</div>
                <i class="bi bi-chevron-right"></i>
            </div>
            
            <div class="action-row-btn" data-bs-toggle="offcanvas" data-bs-target="#offcanvasPrivacySecurity">
                <div class="action-row-left-stack"><i class="bi bi-shield-lock text-secondary fs-5"></i>Privacy & Security</div>
                <i class="bi bi-chevron-right"></i>
            </div>
            
            <a href="logout.php" class="action-row-btn mt-4 border-danger bg-light-danger" style="background-color: #fff5f5;">
                <div class="action-row-left-stack text-danger"><i class="bi bi-box-arrow-left text-danger fs-5"></i>Logout Accounts</div>
                <i class="bi bi-chevron-right text-danger"></i>
            </a>

        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasUploadPhoto" style="width: 400px; border-left: none;">
        <div class="offcanvas-header p-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" style="font-size: 18px;">Update Profile Photo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4 pt-2">
            <form action="proses-profil.php?action=update_profile" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="fullname" value="<?= htmlspecialchars($user['fullname'] ?? ''); ?>">
                <input type="hidden" name="email" value="<?= htmlspecialchars($user['email'] ?? ''); ?>">
                <input type="hidden" name="fakultas" value="<?= htmlspecialchars($user['fakultas'] ?? ''); ?>">
                <input type="hidden" name="prodi" value="<?= htmlspecialchars($user['prodi'] ?? ''); ?>">

                <p class="text-muted small mb-4">Pilih file gambar baru untuk memperbarui avatar akun pengerjaan tugas kuliahmu.</p>

                <div class="mb-4">
                    <label class="form-label">Upload Profile Photo</label>
                    <input type="file" name="avatar" class="form-control" accept="image/png, image/jpeg, image/jpg" required>
                    <span class="text-muted" style="font-size: 11px; display: block; margin-top: 4px;">Format berkas yang didukung: PNG, JPG, JPEG (Max. 2MB)</span>
                </div>
                <button type="submit" class="btn w-100 py-2 fw-medium text-white" style="background-color: #4fa3a5; border-radius: 10px;">✓ Upload Photo</button>
            </form>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNotificationSettings" style="width: 400px; border-left: none;">
        <div class="offcanvas-header p-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" style="font-size: 18px;">Notification Settings</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4 pt-2">
            <form action="proses-profil.php?action=update_notif" method="POST">
                <div class="mb-3">
                    <label class="form-label">Popup Title</label>
                    <input type="text" name="notif_title" class="form-control" value="<?= htmlspecialchars($user['notif_title'] ?? 'Task Reminder'); ?>" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="form-label">Popup encouragement message</label>
                    <textarea name="notif_message" class="form-control" rows="3" required><?= htmlspecialchars($user['notif_message'] ?? 'Stay focused — one small step now will make this task easier to finish.'); ?></textarea>
                </div>
                
                <div class="form-check form-switch d-flex justify-content-between align-items-center p-0 mb-3">
                    <div>
                        <label class="form-label mb-0 d-block">Enable Notifications</label>
                        <span class="text-muted" style="font-size: 11.5px;">Show a popup when you tap the bell icon on a task</span>
                    </div>
                    <input class="form-check-input" type="checkbox" name="enable_notif" value="1" <?= ($user['enable_notif'] ?? 1) == 1 ? 'checked' : ''; ?>>
                </div>

                <div class="form-check form-switch d-flex justify-content-between align-items-center p-0 mb-3">
                    <div>
                        <label class="form-label mb-0 d-block">Show Task Description</label>
                        <span class="text-muted" style="font-size: 11.5px;">Include the task description in the popup</span>
                    </div>
                    <input class="form-check-input" type="checkbox" name="show_desc" value="1" <?= ($user['show_desc'] ?? 1) == 1 ? 'checked' : ''; ?>>
                </div>

                <div class="form-check form-switch d-flex justify-content-between align-items-center p-0 mb-4">
                    <div>
                        <label class="form-label mb-0 d-block">Show Deadline</label>
                        <span class="text-muted" style="font-size: 11.5px;">Include the deadline date and time in the popup</span>
                    </div>
                    <input class="form-check-input" type="checkbox" name="show_deadline" value="1" <?= ($user['show_deadline'] ?? 1) == 1 ? 'checked' : ''; ?>>
                </div>

                <button type="submit" class="btn w-100 py-2 fw-medium text-white" style="background-color: #4fa3a5; border-radius: 10px;">Save Popup Content</button>
            </form>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasPrivacySecurity" style="width: 400px; border-left: none;">
        <div class="offcanvas-header p-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" style="font-size: 18px;">Privacy & Security</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4 pt-2">
            <p class="text-muted mb-4" style="font-size: 13px;">General information about how Tugasku handles your profile and task data.</p>
            
            <div class="privacy-card-segment">
                <div class="privacy-segment-title"><i class="bi bi-database-check text-primary"></i> Data Collection</div>
                <p class="privacy-segment-desc">Tugasku collects only the information you provide during registration (name, student ID, email, study program, faculty). No additional personal data is collected without your explicit consent.</p>
            </div>
            <div class="privacy-card-segment">
                <div class="privacy-segment-title"><i class="bi bi-hdd-network text-success"></i> Data Storage</div>
                <p class="privacy-segment-desc">All your data is stored locally on your device. We do not transmit your personal information or task data to external servers unless you explicitly enable cloud sync (future feature).</p>
            </div>
            <div class="privacy-card-segment">
                <div class="privacy-segment-title"><i class="bi bi-pie-chart text-warning"></i> Data Usage</div>
                <p class="privacy-segment-desc">Your information is used solely to personalize your experience within the app — displaying your name, generating statistics, and managing your tasks. Your data is never sold or shared with third parties.</p>
            </div>
            <div class="privacy-card-segment">
                <div class="privacy-segment-title"><i class="bi bi-shield-check text-info"></i> Account Security</div>
                <p class="privacy-segment-desc">Your account is protected by the credentials you set during registration. We recommend using a strong, unique password. Tugasku does not store your password in plain text.</p>
            </div>
            <div class="privacy-card-segment">
                <div class="privacy-segment-title"><i class="bi bi-cookie text-secondary"></i> Cookies & Tracking</div>
                <p class="privacy-segment-desc">Tugasku does not use cookies or any cross-site tracking technologies. No analytics SDKs are embedded that report your behaviour to external parties.</p>
            </div>
            <div class="privacy-card-segment">
                <div class="privacy-segment-title"><i class="bi bi-hand-thumbs-up text-dark"></i> Your Rights</div>
                <p class="privacy-segment-desc">You have the right to access, correct, or delete your personal data at any time. You can edit your profile information in the Edit Profile section, or log out and delete the app to remove all local data.</p>
            </div>
        </div>
    </div>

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
</body>
</html>