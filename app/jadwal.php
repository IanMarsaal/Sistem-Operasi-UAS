<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: login.php?pesan=belum_login");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($koneksi, "SELECT * FROM schedules WHERE user_id = '$user_id' ORDER BY time ASC");
$schedules_by_day = [
    'Monday' => [],
    'Tuesday' => [],
    'Wednesday' => [],
    'Thursday' => [],
    'Friday' => []
];

while ($row = mysqli_fetch_assoc($query)) {
    $schedules_by_day[$row['day']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugasku - Jadwal Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; min-height: 100vh; }
        .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background-color: #ffffff; border-right: 1px solid #f0f0f0; padding: 30px 24px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-brand { font-size: 22px; font-weight: 700; color: #1a1a1a; letter-spacing: -0.5px; margin-bottom: 40px; padding-left: 12px; }
        .sidebar .nav-link { font-size: 14px; font-weight: 500; color: #6c757d; padding: 12px 16px; border-radius: 10px; margin-bottom: 6px; display: flex; align-items: center; gap: 12px; transition: all 0.2s ease; text-decoration: none; }
        .sidebar .nav-link:hover { color: #4fa3a5; background-color: #f8fbfb; }
        .sidebar .nav-link.active { background-color: rgba(79, 163, 165, 0.08); color: #4fa3a5 !important; border: 1px solid rgba(79, 163, 165, 0.3); }
        .btn-logout { color: #dc3545; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 12px; padding: 12px 16px; }
        .main-content { margin-left: 260px; padding: 40px; }
        .dashboard-panel { background-color: #ffffff; border: 1px solid #f0f0f0; border-radius: 20px; padding: 40px; min-height: 85vh; position: relative; }
        .day-section { margin-bottom: 28px; }
        .day-title { font-size: 15px; font-weight: 700; color: #1a1a1a; margin-bottom: 12px; }
        .empty-day-box { border: 1px solid #f0f0f0; border-radius: 14px; padding: 16px; background-color: #fafafa; text-align: center; color: #a0a0a0; font-size: 13px; }
        .course-card { border: 1px solid #f0f0f0; border-radius: 16px; padding: 20px; background-color: #ffffff; position: relative; transition: all 0.2s; cursor: pointer; }
        .course-card:hover { border-color: #4fa3a5; box-shadow: 0 4px 16px rgba(0,0,0,0.02); }
        .course-name-text { font-size: 16px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px; text-transform: lowercase; }
        .course-name-text::first-letter { text-transform: uppercase; }
        .meta-info-item { font-size: 12px; color: #7f8c8d; font-weight: 500; display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
        .meta-info-item:last-child { margin-bottom: 0; }
        .meta-info-item i { color: #a0a0a0; font-size: 14px; }
        .course-actions { position: absolute; top: 20px; right: 20px; display: flex; gap: 6px; }
        .btn-fab { position: fixed; bottom: 40px; right: 40px; width: 54px; height: 54px; background-color: #4fa3a5; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; border: none; box-shadow: 0 4px 16px rgba(79, 163, 165, 0.4); transition: all 0.2s; z-index: 99; }
        .btn-fab:hover { background-color: #3f8486; transform: scale(1.05); }
        .form-label { font-size: 13px; font-weight: 600; color: #1a1a1a; margin-bottom: 6px; }
        .form-control, .form-select { border-radius: 10px; padding: 10px 14px; border: 1px solid #dcdcdc; font-size: 14px; }
        .modal-notification .modal-content { border-radius: 24px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
        .center-icon-box { width: 74px; height: 74px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 10px auto 20px; }
        .bg-box-success { background-color: rgba(40, 167, 69, 0.1); color: #28a745; }
        .bg-box-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .bg-box-info { background-color: rgba(79, 163, 165, 0.1); color: #4fa3a5; }
        .pop-bounce { animation: pop-bounce 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) both; }
        @keyframes pop-bounce { 0% { transform: scale(0); } 100% { transform: scale(1); } }
        .bell-ring { animation: bell-ring 2.5s ease infinite; transform-origin: 50% 0%; }
        @keyframes bell-ring { 0%, 100% { transform: rotate(0); } 4% { transform: rotate(15deg); } 8% { transform: rotate(-15deg); } 12% { transform: rotate(12deg); } 16% { transform: rotate(-12deg); } 20% { transform: rotate(0); } }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div>
            <div class="sidebar-brand">Tugasku</div>
            <nav class="nav flex-column">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-house-door"></i> Beranda</a>
                <a class="nav-link" href="tasks.php"><i class="bi bi-check2-square"></i> Tugas</a>
                <a class="nav-link active" href="jadwal.php"><i class="bi bi-calendar3"></i> Jadwal</a>
                <a class="nav-link" href="aktivitas.php"><i class="bi bi-graph-up-arrow"></i> Aktivitas</a>
                <a class="nav-link" href="profil.php"><i class="bi bi-person"></i> Profil</a>
            </nav>
        </div>
        <a class="btn-logout" href="logout.php"><i class="bi bi-box-arrow-left"></i> Keluar</a>
    </div>

    <!-- MAIN CONTENT PANEL -->
    <div class="main-content">
        <div class="dashboard-panel">
            <h2 class="fw-bold text-dark mb-5" style="font-size: 26px; letter-spacing: -0.5px;">Jadwal Mata Kuliah</h2>
            
            <?php 
            $hari_indonesia = ['Monday' => 'Monday', 'Tuesday' => 'Tuesday', 'Wednesday' => 'Wednesday', 'Thursday' => 'Thursday', 'Friday' => 'Friday'];
            foreach ($hari_indonesia as $eng_day => $display_day): 
            ?>
                <div class="day-section">
                    <h4 class="day-title"><?= $display_day; ?></h4>
                    
                    <?php if (empty($schedules_by_day[$eng_day])): ?>
                        <div class="empty-day-box">Kelas Kosong</div>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($schedules_by_day[$eng_day] as $class): ?>
                                <div class="col-md-12">
                                    <div class="course-card" onclick="jalankanAlertJadwal(this)"
                                         data-name="<?= htmlspecialchars($class['course_name']); ?>"
                                         data-day="<?= $class['day']; ?>"
                                         data-time="<?= $class['time']; ?>"
                                         data-lecturer="<?= htmlspecialchars($class['lecturer']); ?>"
                                         data-room="<?= htmlspecialchars($class['room']); ?>">
                                        
                                        <h5 class="course-name-text"><?= htmlspecialchars($class['course_name']); ?></h5>
                                        
                                        <div class="meta-info-item"><i class="bi bi-clock"></i> <?= $class['time']; ?></div>
                                        <div class="meta-info-item"><i class="bi bi-person"></i> <?= htmlspecialchars($class['lecturer']); ?></div>
                                        <div class="meta-info-item"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($class['room']); ?></div>
                                        
                                        <div class="course-actions" onclick="event.stopPropagation();">
                                            <button type="button" class="btn btn-sm btn-light border text-secondary rounded-3 px-2 py-1"
                                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditCourse"
                                                    data-id="<?= $class['id']; ?>"
                                                    data-name="<?= htmlspecialchars($class['course_name']); ?>"
                                                    data-day="<?= $class['day']; ?>"
                                                    data-time="<?= $class['time']; ?>"
                                                    data-lecturer="<?= htmlspecialchars($class['lecturer']); ?>"
                                                    data-room="<?= htmlspecialchars($class['room']); ?>">
                                                <i class="bi bi-pencil" style="font-size: 13px;"></i>
                                            </button>
                                            
                                            <button type="button" class="btn btn-sm btn-light border text-danger rounded-3 px-2 py-1"
                                                    data-bs-toggle="modal" data-bs-target="#modalDeleteCourseConfirm"
                                                    data-id="<?= $class['id']; ?>"
                                                    data-name="<?= htmlspecialchars($class['course_name']); ?>">
                                                <i class="bi bi-trash" style="font-size: 13px;"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <button class="btn-fab text-white" data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddCourse">
                <i class="bi bi-plus-lg"></i>
            </button>
        </div>
    </div>

    <!-- DRAWER 1: ADD NEW COURSE -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddCourse" style="width: 400px; border-left: none;">
        <div class="offcanvas-header p-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" style="font-size: 18px;">Tambahkan Jadwal Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4 pt-2">
            <form action="proses-jadwal.php?action=create" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" name="course_name" class="form-control" placeholder="e.g., Database Systems" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <select name="day" class="form-select" required>
                        <option value="" disabled selected hidden>Pilih Hari</option>
                        <option value="Monday">Senin</option>
                        <option value="Tuesday">Selasa</option>
                        <option value="Wednesday">Rabu</option>
                        <option value="Thursday">Kamis</option>
                        <option value="Friday">Jumat</option>
                        <option value="Friday">Sabtu</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Waktu</label>
                    <input type="text" name="time" class="form-control" placeholder="e.g., 08:00 - 10:00" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Dosenr</label>
                    <input type="text" name="lecturer" class="form-control" placeholder="e.g., Dr. Siti Aminah" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="room" class="form-control" placeholder="e.g., Lab 301" required autocomplete="off">
                </div>
                <button type="submit" class="btn w-100 py-2 fw-medium text-white" style="background-color: #4fa3a5; border-radius: 10px;">Tambahkan Jadwal</button>
            </form>
        </div>
    </div>

    <!-- DRAWER 2: EDIT COURSE -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditCourse" style="width: 400px; border-left: none;">
        <div class="offcanvas-header p-4 pb-2 d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold" style="font-size: 18px;">Edit Jadwal</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4 pt-2">
            <form action="proses-jadwal.php?action=update" method="POST">
                <input type="hidden" name="id" id="editCourseId">
                <div class="mb-3">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" name="course_name" class="form-control" placeholder="e.g., Database Systems" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <select name="day" class="form-select" required>
                        <option value="" disabled selected hidden>Pilih Hari</option>
                        <option value="Monday">Senin</option>
                        <option value="Tuesday">Selasa</option>
                        <option value="Wednesday">Rabu</option>
                        <option value="Thursday">Kamis</option>
                        <option value="Friday">Jumat</option>
                        <option value="Friday">Sabtu</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Waktu</label>
                    <input type="text" name="time" class="form-control" placeholder="e.g., 08:00 - 10:00" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Dosenr</label>
                    <input type="text" name="lecturer" class="form-control" placeholder="e.g., Dr. Siti Aminah" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="room" class="form-control" placeholder="e.g., Lab 301" required autocomplete="off">
                </div>
                <button type="submit" class="btn w-100 py-2 fw-medium text-white" style="background-color: #4fa3a5; border-radius: 10px;">Tambahkan Jadwal</button>
            </form>
        </div>
    </div>

    <!-- MODAL ALERT 1 -->
    <div class="modal fade modal-notification" id="modalScheduleDetailAlert" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="center-icon-box bg-box-info"><i class="bi bi-alarm-fill bell-ring"></i></div>
                <h5 class="fw-bold text-dark mb-1" style="font-size: 18px;">Jadwal Kuliah Aktif</h5>
                <p class="text-muted small mb-4">Pengingat aktif untuk mata kuliah ini:</p>
                <div class="p-3 text-start rounded-3 mb-4" style="background-color: #f8fafc; border: 1px solid #f0f0f0; font-size: 13px;">
                    <div class="mb-2"><strong>Mata Kuliah:</strong> <span id="alertName" style="color:#4fa3a5;" class="fw-bold">-</span></div>
                    <div class="mb-2"><strong>Waktu:</strong> <span id="alertTime">-</span> (<span id="alertDay">-</span>)</div>
                    <div class="mb-2"><strong>Dosen:</strong> <span id="alertLecturer">-</span></div>
                    <div><strong>Ruangan:</strong> <span id="alertRoom">-</span></div>
                </div>
                <button type="button" class="btn py-2.5 w-100 fw-semibold text-white rounded-3" style="background-color: #4fa3a5; font-size: 14px; border: none;" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL ALERT 2 -->
    <div class="modal fade modal-notification" id="modalScheduleSuccessNotification" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="center-icon-box bg-box-success"><i class="bi bi-check-circle-fill pop-bounce"></i></div>
                <h5 class="fw-bold text-dark mb-2" id="successTitle" style="font-size: 18px;">Berhasil</h5>
                <p class="text-muted small mb-4" id="successDesc"> Jadwal kuliah berhasil diubah.</p>
                <button type="button" class="btn py-2.5 w-100 fw-semibold text-white rounded-3" style="background-color: #28a745; font-size: 14px; border: none;" data-bs-dismiss="modal">Selesai</button>
            </div>
        </div>
    </div>

    <!-- MODAL ALERT 3 -->
    <div class="modal fade modal-notification" id="modalDeleteCourseConfirm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content p-4 text-center">
                <div class="center-icon-box bg-box-danger"><i class="bi bi-exclamation-triangle-fill pop-bounce"></i></div>
                <h5 class="fw-bold text-dark mb-2" style="font-size: 18px;">Hapus Jadwal?</h5>
                <p class="text-muted small mb-4 px-2" style="line-height: 1.5;">Apakah kamu yakin ingin menghapus jadwal kelas <strong class="text-danger" id="deleteCourseTargetTitle">"Kelas"</strong>? Jadwal ini akan dibersihkan permanen.</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn py-2.5 w-50 fw-semibold btn-light rounded-3" style="font-size: 14px; color: #495057;" data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="btnConfirmDeleteCourseAction" class="btn py-2.5 w-50 fw-semibold text-white rounded-3" style="background-color: #dc3545; font-size: 14px; border: none;">Ya, Hapus</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function jalankanAlertJadwal(card) {
            document.getElementById('alertName').innerText = card.getAttribute('data-name');
            document.getElementById('alertDay').innerText = card.getAttribute('data-day');
            document.getElementById('alertTime').innerText = card.getAttribute('data-time');
            document.getElementById('alertLecturer').innerText = card.getAttribute('data-lecturer');
            document.getElementById('alertRoom').innerText = card.getAttribute('data-room');
            new bootstrap.Modal(document.getElementById('modalScheduleDetailAlert')).show();
        }

        const offcanvasEditCourse = document.getElementById('offcanvasEditCourse');
        if (offcanvasEditCourse) {
            offcanvasEditCourse.addEventListener('show.bs.offcanvas', event => {
                const btn = event.relatedTarget;
                document.getElementById('editCourseId').value = btn.getAttribute('data-id');
                document.getElementById('editCourseName').value = btn.getAttribute('data-name');
                document.getElementById('editCourseDay').value = btn.getAttribute('data-day');
                document.getElementById('editCourseTime').value = btn.getAttribute('data-time');
                document.getElementById('editCourseLecturer').value = btn.getAttribute('data-lecturer');
                document.getElementById('editCourseRoom').value = btn.getAttribute('data-room');
            });
        }

        const modalDeleteCourse = document.getElementById('modalDeleteCourseConfirm');
        if (modalDeleteCourse) {
            modalDeleteCourse.addEventListener('show.bs.modal', event => {
                const btn = event.relatedTarget;
                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name');
                document.getElementById('deleteCourseTargetTitle').innerText = '"' + name + '"';
                document.getElementById('btnConfirmDeleteCourseAction').setAttribute('href', 'proses-jadwal.php?action=delete&id=' + id);
            });
        }

        window.addEventListener('DOMContentLoaded', () => {
            const URLParams = new URLSearchParams(window.location.search);
            if (URLParams.has('pesan')) {
                const pesan = URLParams.get('pesan');
                const titleNode = document.getElementById('successTitle');
                const descNode = document.getElementById('successDesc');
                
                if (pesan === 'tambah_sukses') {
                    titleNode.innerText = "Jadwal Ditambahkan! 🎉";
                    descNode.innerText = "Mata kuliah baru telah berhasil disimpan ke dalam list kalender mingguanmu.";
                    new bootstrap.Modal(document.getElementById('modalScheduleSuccessNotification')).show();
                } else if (pesan === 'update_sukses') {
                    titleNode.innerText = "Perbaruan Sukses! 🔄";
                    descNode.innerText = "Detail informasi kelas dan ruangan kuliah telah sukses diperbarui.";
                    new bootstrap.Modal(document.getElementById('modalScheduleSuccessNotification')).show();
                } else if (pesan === 'hapus_sukses') {
                    titleNode.innerText = "Jadwal Dihapus 🗑️";
                    descNode.innerText = "Mata kuliah tersebut telah berhasil dikeluarkan dari daftar kelas tetap.";
                    new bootstrap.Modal(document.getElementById('modalScheduleSuccessNotification')).show();
                }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>