<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - CV Cepat Kirim Nusantara</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #1b2a47;
            color: #ecf0f1;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s;
        }
        .sidebar-brand {
            padding: 20px 24px;
            font-size: 1.15rem;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .sidebar-brand:hover {
            color: #38bdf8;
        }
        .sidebar-user-badge {
            padding: 12px 20px;
            background: rgba(255,255,255,0.05);
            margin: 12px 16px;
            border-radius: 8px;
            border-left: 3px solid #38bdf8;
        }
        .sidebar-menu {
            padding: 8px 0;
        }
        .sidebar-menu .nav-header {
            padding: 8px 24px;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8da2bb;
            font-weight: 600;
        }
        .sidebar-menu .nav-link {
            padding: 10px 24px;
            color: #cbd5e1;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            text-decoration: none;
        }
        .sidebar-menu .nav-link:hover, .sidebar-menu .nav-link.active {
            color: #ffffff;
            background: rgba(255,255,255,0.08);
            border-left-color: #38bdf8;
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #ffffff;
            height: 64px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .content-area {
            padding: 28px;
            flex: 1;
        }
        .stat-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.08);
        }
        .table-custom th {
            background-color: #f8fafc;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-brand">
            <i class="bi bi-box-seam-fill text-info fs-3"></i>
            <div>
                <div style="line-height: 1.2;">CV Cepat Kirim</div>
                <small class="text-white-50" style="font-size: 0.72rem; font-weight: normal;">Sistem Gudang & Logistik</small>
            </div>
        </a>

        <?php if(auth()->guard()->check()): ?>
            <!-- Logged In Role Indicator -->
            <div class="sidebar-user-badge">
                <div class="small text-white-50">Peran Akun Aktif:</div>
                <div class="fw-bold text-white fs-6">
                    <?php if(Auth::user()->role === 'admin'): ?>
                        <i class="bi bi-shield-check text-danger me-1"></i> Administrator
                    <?php elseif(Auth::user()->role === 'staff_gudang'): ?>
                        <i class="bi bi-boxes text-success me-1"></i> Staff Gudang
                    <?php elseif(Auth::user()->role === 'kurir'): ?>
                        <i class="bi bi-truck text-warning me-1"></i> Kurir Ekspedisi
                    <?php elseif(Auth::user()->role === 'manajer'): ?>
                        <i class="bi bi-graph-up-arrow text-primary me-1"></i> Manajer Operasional
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="sidebar-menu">
            <!-- 1. DASHBOARD & RESI PUBLIK (SEMUA ROLE) -->
            <div class="nav-header">Menu Utama</div>
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-grid-fill"></i> 
                <?php if(Auth::user()->role === 'kurir'): ?> Dashboard Tugas Kurir
                <?php elseif(Auth::user()->role === 'staff_gudang'): ?> Dashboard Gudang
                <?php elseif(Auth::user()->role === 'manajer'): ?> Dashboard KPI Eksekutif
                <?php else: ?> Dashboard Sistem
                <?php endif; ?>
            </a>
            <a href="<?php echo e(route('public.tracking')); ?>" target="_blank" class="nav-link">
                <i class="bi bi-search text-warning"></i> Cek Resi Publik <i class="bi bi-box-arrow-up-right ms-auto" style="font-size: 0.75rem;"></i>
            </a>

            <!-- 2. MENU KHUSUS KURIR -->
            <?php if(Auth::user()->role === 'kurir'): ?>
                <div class="nav-header">Tugas Pengantaran</div>
                <a href="<?php echo e(route('shipments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('shipments.*') ? 'active' : ''); ?>">
                    <i class="bi bi-truck"></i> Daftar Paket Saya
                </a>
            <?php endif; ?>

            <!-- 3. MENU KHUSUS STAFF GUDANG & ADMIN -->
            <?php if(in_array(Auth::user()->role, ['staff_gudang', 'admin'])): ?>
                <div class="nav-header">Operasional Pergudangan</div>
                <a href="<?php echo e(route('items.index')); ?>" class="nav-link <?php echo e(request()->routeIs('items.*') ? 'active' : ''); ?>">
                    <i class="bi bi-boxes"></i> Stok & Inventaris
                </a>
                <a href="<?php echo e(route('stock-movements.index')); ?>" class="nav-link <?php echo e(request()->routeIs('stock-movements.*') ? 'active' : ''); ?>">
                    <i class="bi bi-arrow-left-right"></i> Mutasi Keluar/Masuk
                </a>
                <a href="<?php echo e(route('warehouses.index')); ?>" class="nav-link <?php echo e(request()->routeIs('warehouses.*') ? 'active' : ''); ?>">
                    <i class="bi bi-building"></i> Gudang & Zonasi Rak
                </a>
            <?php endif; ?>

            <!-- 4. MENU PENGIRIMAN LOGISTIK (ADMIN, GUDANG, MANAJER) -->
            <?php if(in_array(Auth::user()->role, ['admin', 'staff_gudang', 'manajer'])): ?>
                <div class="nav-header">Ekspedisi & Pengiriman</div>
                <a href="<?php echo e(route('shipments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('shipments.*') ? 'active' : ''); ?>">
                    <i class="bi bi-truck"></i> 
                    <?php if(Auth::user()->role === 'manajer'): ?> Monitoring Pengiriman
                    <?php else: ?> Pengiriman & Resi
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <!-- 5. MENU KHUSUS MANAJER & ADMIN -->
            <?php if(in_array(Auth::user()->role, ['manajer', 'admin'])): ?>
                <div class="nav-header">Pengadaan & Mitra</div>
                <a href="<?php echo e(route('suppliers.index')); ?>" class="nav-link <?php echo e(request()->routeIs('suppliers.*') ? 'active' : ''); ?>">
                    <i class="bi bi-shop"></i> Mitra Supplier
                </a>
                <a href="<?php echo e(route('purchase-orders.index')); ?>" class="nav-link <?php echo e(request()->routeIs('purchase-orders.*') ? 'active' : ''); ?>">
                    <i class="bi bi-file-earmark-text"></i> Purchase Order (PO)
                </a>

                <div class="nav-header">Pelaporan & Audit</div>
                <a href="<?php echo e(route('reports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                    <i class="bi bi-file-bar-graph"></i> Laporan & Cetak Resmi
                </a>
            <?php endif; ?>

            <!-- 6. MENU KHUSUS ADMINISTRATOR SISTEM -->
            <?php if(Auth::user()->role === 'admin'): ?>
                <div class="nav-header">Administrasi Sistem</div>
                <a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people-fill"></i> Kelola Pengguna (Users)
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div>
                <h5 class="mb-0 fw-semibold text-secondary"><?php echo $__env->yieldContent('page_title', 'Sistem Manajemen Gudang & Logistik'); ?></h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php if(auth()->guard()->check()): ?>
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-semibold text-dark"><?php echo e(Auth::user()->name); ?></div>
                        <small class="text-muted text-capitalize">
                            <?php if(Auth::user()->role === 'admin'): ?>
                                <span class="badge bg-danger">Administrator</span>
                            <?php elseif(Auth::user()->role === 'manajer'): ?>
                                <span class="badge bg-primary">Manajer Operasional</span>
                            <?php elseif(Auth::user()->role === 'staff_gudang'): ?>
                                <span class="badge bg-success">Staff Gudang</span>
                            <?php elseif(Auth::user()->role === 'kurir'): ?>
                                <span class="badge bg-warning text-dark">Kurir Ekspedisi</span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Flash Notification -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div><?php echo e(session('success')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-shield-x me-2 fs-5"></i>
                    <div><?php echo e(session('error')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($errors) && $errors->any()): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Periksa kembali input Anda:</div>
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>

        <!-- Footer -->
        <footer class="py-3 px-4 bg-white border-top text-center text-muted small">
            &copy; 2025 <strong>CV Cepat Kirim Nusantara</strong> — Sistem Informasi Manajemen Gudang & Logistik.
        </footer>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/layouts/app.blade.php ENDPATH**/ ?>