<?php $__env->startSection('title', 'Manajemen Supplier'); ?>
<?php $__env->startSection('page_title', 'Master Data Mitra Supplier'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Mitra Supplier</h4>
        <small class="text-muted">Penyedia barang kebutuhan logistik, packaging, dan produk retail</small>
    </div>
    <a href="<?php echo e(route('suppliers.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Supplier Baru
    </a>
</div>

<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Supplier</th>
                    <th>Contact Person</th>
                    <th>No. Telepon & Email</th>
                    <th>Alamat</th>
                    <th class="text-center">Total PO</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><code><?php echo e($sup->code); ?></code></td>
                        <td class="fw-bold text-dark"><?php echo e($sup->name); ?></td>
                        <td><?php echo e($sup->contact_person ?? '-'); ?></td>
                        <td>
                            <div><i class="bi bi-telephone text-muted"></i> <?php echo e($sup->phone); ?></div>
                            <?php if($sup->email): ?>
                                <div class="text-muted small"><i class="bi bi-envelope"></i> <?php echo e($sup->email); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?php echo e($sup->address); ?></td>
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary"><?php echo e($sup->purchase_orders_count); ?> PO</span>
                        </td>
                        <td class="text-center">
                            <span class="badge <?php echo e($sup->status === 'active' ? 'bg-success' : 'bg-secondary'); ?>">
                                <?php echo e($sup->status === 'active' ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        </td>
                        <td class="text-end">
                            <a href="<?php echo e(route('suppliers.edit', $sup)); ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data supplier.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/suppliers/index.blade.php ENDPATH**/ ?>