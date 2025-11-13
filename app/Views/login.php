<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            overflow: hidden;
            margin: 0;
        }

        /* BAGIAN KIRI (GAMBAR HIJAU) */
        .left-side {
            background-color: #00b894;
            background-image: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            position: relative;
            padding: 40px;
        }

        /* Dekorasi Background */
        .decoration-star {
            position: absolute;
            color: rgba(255,255,255,0.2);
            animation: twinkle 3s infinite ease-in-out;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.2; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        /* GAMBAR DASHBOARD PREVIEW */
        .dashboard-frame {
            width: 100%;
            max-width: 650px;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg); /* Efek 3D Miring dikit */
            transition: transform 0.5s ease;
        }

        .dashboard-frame:hover {
            transform: perspective(1000px) rotateY(0deg) rotateX(0deg) scale(1.02); /* Efek saat disentuh mouse */
        }

        .app-preview-img {
            width: 100%;
            border-radius: 8px;
            display: block;
        }

        /* BAGIAN KANAN (FORM PUTIH) */
        .right-side {
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 80px;
        }

        /* Responsive HP */
        @media (max-width: 992px) {
            .left-side { display: none; }
            .right-side { padding: 20px 30px; height: 100vh; }
        }

        /* Styling Input */
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #dfe6e9;
            background-color: #fdfdfd;
        }
        .form-control:focus {
            border-color: #00b894;
            box-shadow: 0 0 0 3px rgba(0, 184, 148, 0.1);
        }

        .btn-login {
            background-color: #00b894;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background-color: #019779;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 184, 148, 0.3);
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            background-color: #00b894;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0, 184, 148, 0.3);
        }
    </style>
</head>
<body>

<div class="container-fluid h-100">
    <div class="row h-100">
        
        <div class="col-lg-7 left-side d-none d-lg-flex">
            <i class="fa-solid fa-star decoration-star" style="top: 10%; left: 10%; font-size: 20px;"></i>
            <i class="fa-solid fa-circle decoration-star" style="bottom: 15%; right: 10%; font-size: 15px;"></i>
            <i class="fa-solid fa-square decoration-star" style="top: 20%; right: 20%; font-size: 12px; transform: rotate(45deg);"></i>

            <div class="text-center mb-5">
                <h2 class="fw-bold mb-2"><i class="fa-solid fa-box-open me-2"></i>Kasir Pro</h2>
                <p class="opacity-75">Solusi Manajemen Gudang & Kasir Terintegrasi</p>
            </div>

            <div class="dashboard-frame">
                <img src="<?= base_url('uploads/dashboard_preview.png') ?>" 
                     onerror="this.src='https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1000&q=80'" 
                     alt="Dashboard Preview" class="app-preview-img">
            </div>
            
            <p class="mt-4 text-white opacity-75 small">
                <i class="fa-solid fa-check-circle me-1"></i> Realtime Stock &nbsp;
                <i class="fa-solid fa-check-circle me-1"></i> Scan QR Code &nbsp;
                <i class="fa-solid fa-check-circle me-1"></i> Laporan Keuangan
            </p>
        </div>

        <div class="col-lg-5 col-md-12 right-side">
            
            <div class="d-flex align-items-center mb-4">
                <div class="brand-logo">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div class="ms-3">
                    <h4 class="fw-bold mb-0">Login Akun</h4>
                    <small class="text-muted">Kasir Pro</small>
                </div>
            </div>

            <p class="text-muted mb-4">Selamat datang kembali! Silakan masukkan detail akun Anda untuk mengakses panel.</p>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 shadow-sm border-0" style="font-size: 14px; border-left: 4px solid #dc3545 !important;">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login/proses') ?>" method="post">
                
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-regular fa-user"></i></span>
                        <input type="text" name="username" class="form-control border-start-0" placeholder="Contoh: admin" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label text-secondary small fw-bold">Password</label>
                        <a href="#" class="text-decoration-none small" style="color: #00b894;">Lupa Password?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control border-start-0 border-end-0" placeholder="Masukkan password" required>
                        <span class="input-group-text bg-white border-start-0" style="cursor: pointer;" onclick="togglePassword()">
                            <i class="fa-regular fa-eye text-muted" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="d-grid mb-4 mt-4">
                    <button type="submit" class="btn btn-primary btn-login shadow-sm">
                        MASUK SEKARANG <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>
                </div>

            </form>
            <div class="text-center mt-3">
                <small class="text-muted">Belum punya akun? <a href="#" class="fw-bold text-decoration-none" style="color: #00b894;">Hubungi IT Support</a></small>
            </div>

            <div class="text-center mt-5 text-muted" style="font-size: 11px;">
                &copy; <?= date('Y') ?> Sistem Inventaris Pro. Versi 1.0
            </div>

        </div>
    </div>
</div>

<script>
    function togglePassword() {
        var input = document.getElementById("passwordInput");
        var icon = document.getElementById("eyeIcon");
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>

</body>
</html>