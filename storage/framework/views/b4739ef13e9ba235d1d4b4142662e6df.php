<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CV Cepat Kirim Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1b2a47 0%, #0d1727 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
            max-width: 900px;
            width: 100%;
            overflow: hidden;
        }
        .demo-account-badge {
            cursor: pointer;
            transition: all 0.2s;
        }
        .demo-account-badge:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="row g-0">
        <!-- Left Side: Brand & Visual -->
        <div class="col-lg-5 p-5 text-white d-flex flex-column justify-content-between" style="background: #1e3a5f;">
            <div>
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-box-seam-fill text-warning fs-1"></i>
                    <div>
                        <h4 class="mb-0 fw-bold">CV Cepat Kirim</h4>
                        <small class="text-white-50">Logistik & Pergudangan</small>
                    </div>
                </div>
                <h3 class="fw-bold mb-3">Sistem Informasi Terintegrasi</h3>
                <p class="text-white-50 small mb-4">
                    Solusi digital manajemen gudang modern, pelacakan pengiriman barang secara real-time, dan kontrol inventaris akurat.
                </p>
                <div class="d-flex flex-column gap-2 small text-light">
                    <div><i class="bi bi-check-circle-fill text-success me-2"></i> Akurasi stok hingga 98%</div>
                    <div><i class="bi bi-check-circle-fill text-success me-2"></i> Tracking resi instan real-time</div>
                    <div><i class="bi bi-check-circle-fill text-success me-2"></i> Terintegrasi 5 modul operasional</div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top border-white-50">
                <a href="<?php echo e(route('public.tracking')); ?>" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-search me-1"></i> Layanan Cek Resi Publik
                </a>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="col-lg-7 p-5 bg-white">
            <h4 class="fw-bold text-dark mb-1">Masuk ke Akun</h4>
            <p class="text-muted small mb-4">Silakan masukkan email dan kata sandi Anda untuk mengakses sistem</p>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle me-1"></i> <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.post')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-control" placeholder="nama@cepatkirim.id" value="<?php echo e(old('email', 'admin@cepatkirim.id')); ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" value="password123" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 small">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label text-muted" for="remember">Ingat Saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                </button>
            </form>

            <!-- Quick Demo Login Helpers -->
            <div class="mt-4 pt-3 border-top">
                <div class="text-muted small fw-semibold mb-2">Akun Uji Coba Demo (Klik untuk otomatis isi):</div>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="border rounded p-2 demo-account-badge bg-light" onclick="fillLogin('admin@cepatkirim.id')">
                            <span class="badge bg-danger mb-1">Admin</span>
                            <div class="small fw-bold">admin@cepatkirim.id</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Pass: password123</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2 demo-account-badge bg-light" onclick="fillLogin('gudang@cepatkirim.id')">
                            <span class="badge bg-success mb-1">Staff Gudang</span>
                            <div class="small fw-bold">gudang@cepatkirim.id</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Pass: password123</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2 demo-account-badge bg-light" onclick="fillLogin('kurir@cepatkirim.id')">
                            <span class="badge bg-warning text-dark mb-1">Kurir</span>
                            <div class="small fw-bold">kurir@cepatkirim.id</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Pass: password123</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2 demo-account-badge bg-light" onclick="fillLogin('manajer@cepatkirim.id')">
                            <span class="badge bg-primary mb-1">Manajer</span>
                            <div class="small fw-bold">manajer@cepatkirim.id</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Pass: password123</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }
</script>

</body>
</html>
<?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/auth/login.blade.php ENDPATH**/ ?>