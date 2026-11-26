<?php $__env->startSection('title', 'Manajemen Pengiriman'); ?>
<?php $__env->startSection('page_title', 'Pengiriman Paket & Resi Logistik'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Surat Jalan & Resi Pengiriman</h4>
        <small class="text-muted">Kelola pengiriman barang, update status timeline, penugasan kurir, dan cetak surat jalan</small>
    </div>
    <?php if(in_array(Auth::user()->role, ['admin', 'staff_gudang'])): ?>
        <a href="<?php echo e(route('shipments.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Buat Resi Pengiriman Baru
        </a>
    <?php endif; ?>
</div>

<!-- Search & Status Filter -->
<div class="card stat-card bg-white p-3 mb-4">
    <form action="<?php echo e(route('shipments.index')); ?>" method="GET" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari No. Resi, Pengirim, atau Penerima..." value="<?php echo e(request('search')); ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Semua Status Pengiriman --</option>
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($st); ?>" <?php echo e(request('status') === $st ? 'selected' : ''); ?>><?php echo e($st); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            <?php if(request()->anyFilled(['search', 'status'])): ?>
                <a href="<?php echo e(route('shipments.index')); ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table -->
<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>No. Resi</th>
                    <th>Layanan</th>
                    <th>Pengirim (Kota)</th>
                    <th>Penerima (Tujuan)</th>
                    <th>Kurir</th>
                    <th class="text-end">Berat & Biaya</th>
                    <th>Status Terkini</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $shipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <a href="<?php echo e(route('shipments.show', $s)); ?>" class="fw-bold text-primary text-decoration-none">
                                <?php echo e($s->tracking_number); ?>

                            </a>
                            <div class="text-muted" style="font-size: 0.72rem;"><?php echo e($s->created_at->format('d/m/Y H:i')); ?></div>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?php echo e($s->service_type); ?></span></td>
                        <td>
                            <div class="fw-semibold"><?php echo e($s->sender_name); ?></div>
                            <div class="text-muted small"><?php echo e($s->sender_city); ?></div>
                        </td>
                        <td>
                            <div class="fw-semibold"><?php echo e($s->receiver_name); ?></div>
                            <div class="text-muted small"><?php echo e($s->receiver_city); ?></div>
                        </td>
                        <td>
                            <?php if($s->courier): ?>
                                <div class="small fw-semibold text-dark"><i class="bi bi-person"></i> <?php echo e($s->courier->name); ?></div>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-muted">Belum Ditugaskan</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="fw-semibold"><?php echo e($s->total_weight); ?> kg</div>
                            <div class="text-muted small">Rp <?php echo e(number_format($s->shipping_cost, 0, ',', '.')); ?> (<?php echo e($s->payment_status); ?>)</div>
                        </td>
                        <td>
                            <?php if($s->current_status === 'Terkirim'): ?>
                                <span class="badge bg-success"><i class="bi bi-check2-circle"></i> Terkirim</span>
                            <?php elseif(str_contains($s->current_status, 'Perjalanan') || str_contains($s->current_status, 'Diantar')): ?>
                                <span class="badge bg-warning text-dark"><i class="bi bi-truck"></i> <?php echo e($s->current_status); ?></span>
                            <?php else: ?>
                                <span class="badge bg-info"><i class="bi bi-clock"></i> <?php echo e($s->current_status); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('shipments.show', $s)); ?>" class="btn btn-outline-primary" title="Tracking & Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if(in_array(Auth::user()->role, ['admin', 'staff_gudang'])): ?>
                                    <a href="<?php echo e(route('shipments.print', $s)); ?>" target="_blank" class="btn btn-outline-dark" title="Cetak Surat Jalan">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pengiriman paket.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($shipments->hasPages()): ?>
        <div class="card-footer bg-white py-3">
            <?php echo e($shipments->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/shipments/index.blade.php ENDPATH**/ ?>