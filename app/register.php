<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugasku - Daftar Akun</title>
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
            max-width: 480px; /* Lebar ditambah sedikit agar dropdown berjejer rapi profesional */
            width: 100%;
            padding: 20px;
        }
        /* KOTAK PEMBUNGKUS UTAMA (PREMIUM REGISTER CARD) */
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
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="auth-container">
        
        <!-- KOTAK PEMBUNGKUS BARU -->
        <div class="auth-card">
            
            <!-- Header Judul -->
            <div class="mb-4 text-center">
                <h1 class="fw-bold text-dark mb-1" style="font-size: 28px; letter-spacing: -0.5px;">Buat Akun</h1>
                <p class="text-muted" style="font-size: 13.5px;">Masuk Ke Tugasku Untuk Mengelola Tugas Anda</p>
            </div>

            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'terdaftar'): ?>
                <div class="alert alert-danger text-center py-2" style="border-radius: 10px; font-size: 14px;">
                    NIM atau Email sudah pernah digunakan!
                </div>
            <?php endif; ?>

            <!-- Form Registrasi -->
            <form action="proses-register.php" method="POST">
                
                <!-- Full Name -->
                <div class="mb-3">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Masukan Username Anda" required autocomplete="off">
                </div>

                <!-- Student ID (NIM) -->
                <div class="mb-3">
                    <label for="nim" class="form-label">Student ID (NIM)</label>
                    <input type="text" name="nim" id="nim" class="form-control" placeholder="Masukan NIM Anda" required autocomplete="off">
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="student@university.edu" required autocomplete="off">
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Buat Password Anda" required>
                        <i class="bi bi-eye password-toggle" id="toggleIcon" onclick="togglePasswordVisibility()"></i>
                    </div>
                </div>

                <!-- PILIHAN FAKULTAS -->
                <div class="mb-3">
                    <label for="fakultas" class="form-label">Faculty (Fakultas)</label>
                    <select name="fakultas" id="fakultas" class="form-select" required onchange="gantiOpsiProdiRegister()">
                        <option value="" disabled selected hidden>Pilih Fakultas Anda</option>
                        <option value="Fakultas Ekonomi">Fakultas Ekonomi</option>
                        <option value="Fakultas Teknik">Fakultas Teknik</option>
                        <option value="Fakultas FMIPA">Fakultas FMIPA</option>
                        <option value="Fakultas Ilmu Komputer">Fakultas Ilmu Komputer</option>
                    </select>
                </div>

                <!-- DROPDOWN PRODI KOSONG (DIISI OTOMATIS OLEH JAVASCRIPT) -->
                <div class="mb-4">
                    <label for="prodi" class="form-label">Study Program (Prodi)</label>
                    <select name="prodi" id="prodi" class="form-select" required>
                        <option value="" disabled selected hidden>Pilih Program Studi Anda</option>
                    </select>
                </div>

                <!-- Tombol Submit Register -->
                <button type="submit" name="register" class="btn btn-brand w-100 mb-4">Register</button>

                <!-- Link kembali ke Login -->
                <div class="text-center">
                    <p class="text-muted" style="font-size: 13.5px; margin: 0;">Sudah Punya Akun? <a href="login.php" class="text-brand fw-medium">Login</a></p>
                </div>

            </form>
            
        </div>

    </div>

    <!-- SCRIPT JAVASCRIPT DROPDOWN MAPPING -->
    <script>
        const pemetaanProdi = {
            "Fakultas Ekonomi": ["Ekonomi Pembangunan", "Akuntansi", "Manajemen"],
            "Fakultas Teknik": ["Teknik Sipil", "Teknik Industri", "Teknik Mesin", "Teknik Elektro"],
            "Fakultas FMIPA": ["Kimia", "Matematika", "Biologi", "Fisika", "Bioteknologi"],
            "Fakultas Ilmu Komputer": ["Sistem Informasi", "Ilmu Komputer", "Teknik Informatika"]
        };

        function gantiOpsiProdiRegister() {
            const selectFakultas = document.getElementById("fakultas");
            const selectProdi = document.getElementById("prodi");
            const fakultasTerpilih = selectFakultas.value;

            selectProdi.innerHTML = '<option value="" disabled selected hidden>Pilih Program Studi Anda</option>';

            if (pemetaanProdi[fakultasTerpilih]) {
                pemetaanProdi[fakultasTerpilih].forEach(prodi => {
                    const opsi = document.createElement("option");
                    opsi.value = prodi;
                    opsi.innerText = prodi;
                    selectProdi.appendChild(opsi);
                });
            }
        }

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
    </script>
</body>
</html>