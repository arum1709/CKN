<?php $__env->startSection('title', 'Purchase Orders (PO)'); ?>
<?php $__env->startSection('page_title', 'Purchase Order (PO) Pengadaan Barang'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Purchase Order (PO)</h4>
        <small class="text-muted">Pemesanan pengadaan stok barang dan perlengkapan logistik ke supplier</small>
    </div>
    <a href="<?php echo e(route('purchase-orders.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Buat Purchase Order Baru
    </a>
</div>

<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>No. PO</th>
                    <th>Supplier</th>
                    <th>Gudang Tujuan</th>
                    <th>Tgl Pesan</th>
                    <th>Estimasi Tiba</th>
                    <th class="text-end">Total Nilai</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $purchaseOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <a href="<?php echo e(route('purchase-orders.show', $po)); ?>" class="fw-bold text-primary text-decoration-none">
                                <?php echo e($po->po_number); ?>

                            </a>
                        </td>
                        <td>
                            <div class="fw-semibold"><?php echo e($po->supplier->name); ?></div>
                            <small class="text-muted"><?php echo e($po->supplier->contact_person); ?></small>
                        </td>
                        <td><?php echo e($po->warehouse->name); ?></td>
                        <td><?php echo e(date('d/m/Y', strtotime($po->order_date))); ?></td>
                        <td><?php echo e($po->expected_date ? date('d/m/Y', strtotime($po->expected_date)) : '-'); ?></td>
                        <td class="text-end fw-bold">Rp <?php echo e(number_format($po->total_amount, 0, ',', '.')); ?></td>
                        <td>
                            <?php if($po->status === 'Selesai'): ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php elseif($po->status === 'Dipesan'): ?>
                                <span class="badge bg-primary">Dipesan</span>
                            <?php elseif($po->status === 'Sebagian Diterima'): ?>
                                <span class="badge bg-warning text-dark">Sebagian Diterima</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e($po->status); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?php echo e(route('purchase-orders.show', $po)); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada Purchase Order.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/purchase_orders/index.blade.php ENDPATH**/ ?>