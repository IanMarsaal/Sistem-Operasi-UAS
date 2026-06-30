<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugasku - Login</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Diperbarui ke latar abu lembut industri agar kotak pembungkus menonjol */
            min-height: 100vh;
        }
        .auth-container {
            max-width: 450px;
            width: 100%;
            padding: 20px;
        }
        /* KOTAK PEMBUNGKUS UTAMA (PREMIUM AUTH CARD) */
        .auth-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 10px 25px rgba(148, 163, 184, 0.05);
        }
        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 14px;
            border: 1px solid #dcdcdc;
            font-size: 14px;
            color: #495057;
            transition: all 0.2s ease-in-out;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4fa3a5;
            box-shadow: 0 0 0 0.2rem rgba(79, 163, 165, 0.15);
            background-color: #ffffff;
        }
        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        .btn-brand {
            background-color: #4fa3a5;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .btn-brand:hover {
            background-color: #3f8486;
            color: white;
        }
        .text-brand {
            color: #4fa3a5;
            text-decoration: none;
        }
        .text-brand:hover {
            text-decoration: underline;
        }

        /* MODAL FORGET PASSWORD INDUSTRIAL INTERACTIVE STYLE */
        .modal-modern .modal-content {
            border-radius: 24px;
            border: none;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            padding: 10px;
        }
        .modal-icon-circle {
            width: 64px;
            height: 64px;
            background-color: rgba(79, 163, 165, 0.1);
            color: #4fa3a5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 20px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="auth-container">
        
        <!-- KOTAK PEMBUNGKUS BARU -->
        <div class="auth-card">
            
            <!-- Header Judul di dalam Kotak -->
            <div class="text-center mb-4">
                <h1 class="fw-bold text-dark mb-1" style="font-size: 32px; letter-spacing: -0.5px;">Tugasku</h1>
                <p class="text-muted" style="font-size: 13.5px; line-height: 1.4;">Management Tugas Anda Secara Profesional Dengan Tugasku!</p>
            </div>

            <!-- Notifikasi Error/Gagal Login jika ada -->
            <?php if(isset($_GET['pesan'])): ?>
                <?php if($_GET['pesan'] == 'gagal'): ?>
                    <div class="alert alert-danger text-center py-2" style="border-radius: 10px; font-size: 14px;">
                        Email atau password salah!
                    </div>
                <?php elseif($_GET['pesan'] == 'registrasi_sukses'): ?>
                    <div class="alert alert-success text-center py-2" style="border-radius: 10px; font-size: 14px;">
                        Akun berhasil dibuat! Silakan login.
                    </div>
                <?php elseif($_GET['pesan'] == 'belum_login'): ?>
                    <div class="alert alert-warning text-center py-2" style="border-radius: 10px; font-size: 14px;">
                        Harap login terlebih dahulu!
                    </div>
                <!-- Notifikasi Tambahan untuk Fitur Lupa Password -->
                <?php elseif($_GET['pesan'] == 'reset_sukses'): ?>
                    <div class="alert alert-success text-center py-2" style="border-radius: 10px; font-size: 14px;">
                        Password berhasil diubah! Silakan login.
                    </div>
                <?php elseif($_GET['pesan'] == 'reset_gagal'): ?>
                    <div class="alert alert-danger text-center py-2" style="border-radius: 10px; font-size: 14px;">
                        Email tidak terdaftar di sistem kami!
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Form Login -->
            <form action="proses-login.php" method="POST">
                
                <!-- Input Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="student@university.edu" required autocomplete="off">
                </div>

                <!-- Input Password -->
                <div class="mb-2">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukan Password Anda" required>
                        <i class="bi bi-eye password-toggle" id="toggleIcon" onclick="togglePasswordVisibility()"></i>
                    </div>
                </div>

                <!-- Lupa Password Memicu Modal Interaktif -->
                <div class="text-end mb-4">
                    <a href="#" class="text-brand" style="font-size: 13px; font-weight: 500;" data-bs-toggle="modal" data-bs-target="#modalForgetPassword">Lupa Password?</a>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" name="login" class="btn btn-brand w-100 mb-4">Login</button>

                <!-- Link ke Register -->
                <div class="text-center">
                    <p class="text-muted" style="font-size: 13.5px; margin: 0;">Belum punya akun? <a href="register.php" class="text-brand fw-medium">Daftar</a></p>
                </div>

            </form>
            
        </div>

    </div>

    <!-- WIDGET INTERAKTIF: POP-UP MODAL FORGET PASSWORD SKALA INDUSTRI -->
    <div class="modal fade modal-modern" id="modalForgetPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content p-4">
                <div class="text-center">
                    <div class="modal-icon-circle">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 19px;">Reset Password</h5>
                    <p class="text-muted small mb-4">Masukkan email akun Anda untuk mengubah kata sandi lama secara langsung.</p>
                </div>
                
                <!-- FIX DISINI: Diarahkan langsung ke file proses-lupa-password.php -->
                <form action="proses-lupa-password.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email Terdaftar</label>
                        <div class="position-relative">
                            <input type="email" name="reset_email" class="form-control" placeholder="student@university.edu" required autocomplete="off">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Password Baru Anda</label>
                        <div class="password-wrapper">
                            <input type="password" name="new_password" id="resetPasswordInput" class="form-control" placeholder="Buat password baru yang kuat" required>
                            <i class="bi bi-eye password-toggle" id="toggleResetIcon" onclick="toggleResetPasswordVisibility()"></i>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light py-2.5 w-50 fw-semibold text-secondary" style="border-radius: 10px; font-size: 14px;" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="submit_reset" class="btn py-2.5 w-50 fw-semibold text-white" style="background-color: #4fa3a5; border-radius: 10px; font-size: 14px; border:none;">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript Fungsionalitas Kunci -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }

        function toggleResetPasswordVisibility() {
            const resetInput = document.getElementById('resetPasswordInput');
            const resetIcon = document.getElementById('toggleResetIcon');
            
            if (resetInput.type === 'password') {
                resetInput.type = 'text';
                resetIcon.classList.remove('bi-eye');
                resetIcon.classList.add('bi-eye-slash');
            } else {
                resetInput.type = 'password';
                resetIcon.classList.remove('bi-eye-slash');
                resetIcon.classList.add('bi-eye');
            }
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>