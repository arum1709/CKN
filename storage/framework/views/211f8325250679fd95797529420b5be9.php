<?php $__env->startSection('title', 'Dashboard Kurir'); ?>
<?php $__env->startSection('page_title', 'Tugas & Rute Pengantaran Kurir'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card stat-card bg-primary text-white p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-1"><i class="bi bi-person-badge me-2"></i> Halo, <?php echo e(Auth::user()->name); ?>!</h4>
                    <p class="mb-0 text-white-50">Selamat bertugas. Silakan cek daftar paket yang harus diantar ke alamat penerima hari ini.</p>
                </div>
                <div class="badge bg-light text-primary px-3 py-2 fs-6">
                    <i class="bi bi-truck me-1"></i> Tim Kurir Ekspedisi
                </div>
            </div>
        </div>
    </div>

    <!-- Courier Metrics -->
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-white p-3 h-100">
            <div class="text-muted small fw-semibold text-uppercase">Total Paket Ditugaskan</div>
            <h2 class="fw-bold text-dark mb-0 mt-1"><?php echo e($myTotalShipments); ?></h2>
            <small class="text-muted">Semua Penugasan</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-warning">
            <div class="text-muted small fw-semibold text-uppercase">Sedang Diantar</div>
            <h2 class="fw-bold text-warning mb-0 mt-1"><?php echo e($myOnDelivery); ?></h2>
            <small class="text-muted">Dalam Perjalanan</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-info">
            <div class="text-muted small fw-semibold text-uppercase">Menunggu Diantar</div>
            <h2 class="fw-bold text-info mb-0 mt-1"><?php echo e($myPending); ?></h2>
            <small class="text-muted">Siap Berangkat</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-success">
            <div class="text-muted small fw-semibold text-uppercase">Sukses Terkirim</div>
            <h2 class="fw-bold text-success mb-0 mt-1"><?php echo e($myDelivered); ?></h2>
            <small class="text-muted">Paket Selesai</small>
        </div>
    </div>
</div>

<!-- Courier Shipment Task List -->
<div class="card stat-card bg-white">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-card-checklist text-primary me-2"></i> Daftar Paket Tugas Saya</h5>
        <span class="badge bg-primary-subtle text-primary"><?php echo e($myShipments->total()); ?> Resi</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0 align-middle">
            <thead>
                <tr>
                    <th>No. Resi & Layanan</th>
                    <th>Nama & Alamat Penerima</th>
                    <th>No. Telepon Penerima</th>
                    <th>Status Kiriman</th>
                    <th class="text-end">Aksi Kurir</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $myShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <a href="<?php echo e(route('shipments.show', $s)); ?>" class="fw-bold text-primary text-decoration-none fs-6">
                                <?php echo e($s->tracking_number); ?>

                            </a>
                            <div class="text-muted small"><?php echo e($s->service_type); ?> (<?php echo e($s->total_weight); ?> kg)</div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo e($s->receiver_name); ?></div>
                            <div class="small text-secondary"><?php echo e($s->receiver_address); ?>, <?php echo e($s->receiver_city); ?></div>
                        </td>
                        <td>
                            <a href="tel:<?php echo e($s->receiver_phone); ?>" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-telephone-fill me-1"></i> <?php echo e($s->receiver_phone); ?>

                            </a>
                        </td>
                        <td>
                            <?php if($s->current_status === 'Terkirim'): ?>
                                <span class="badge bg-success"><i class="bi bi-check2-circle"></i> Terkirim</span>
                            <?php elseif($s->current_status === 'Sedang Diantar Kurir'): ?>
                                <span class="badge bg-warning text-dark"><i class="bi bi-truck"></i> Sedang Diantar</span>
                            <?php else: ?>
                                <span class="badge bg-info"><?php echo e($s->current_status); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?php echo e(route('shipments.show', $s)); ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-arrow-repeat me-1"></i> Update Status / Tanda Terima
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-check-circle text-success fs-1 d-block mb-2"></i>
                            Saat ini belum ada tugas paket yang dialokasikan kepada Anda.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($myShipments->hasPages()): ?>
        <div class="card-footer bg-white py-3">
            <?php echo e($myShipments->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/dashboard/kurir.blade.php ENDPATH**/ ?>