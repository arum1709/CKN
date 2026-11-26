<?php $__env->startSection('title', 'Dashboard Manajer'); ?>
<?php $__env->startSection('page_title', 'Executive Dashboard KPI & Analisis Bisnis'); ?>

<?php $__env->startSection('content'); ?>
<!-- Welcome Header -->
<div class="card stat-card text-white p-4 mb-4" style="background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-graph-up-arrow text-warning me-2"></i> Executive Dashboard — <?php echo e(Auth::user()->name); ?></h4>
            <p class="mb-0 text-white-50">Monitoring indikator kinerja operasional (KPI), total nilai aset inventaris, efektivitas pengiriman, dan audit pengadaan.</p>
        </div>
        <div class="badge bg-primary px-3 py-2 fs-6">
            <i class="bi bi-person-workspace me-1"></i> Manajer Operasional
        </div>
    </div>
</div>

<!-- Manager Quick Actions -->
<div class="card stat-card bg-white p-3 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="fw-bold text-dark"><i class="bi bi-gear-wide-connected text-primary me-1"></i> Tindakan Manajerial:</span>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-sm btn-dark">
                <i class="bi bi-printer me-1"></i> Cetak Rekapitulasi Laporan Resmi
            </a>
            <a href="<?php echo e(route('purchase-orders.index')); ?>" class="btn btn-sm btn-primary">
                <i class="bi bi-file-earmark-check me-1"></i> Review & Kelola Purchase Order
            </a>
            <a href="<?php echo e(route('shipments.index')); ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-truck me-1"></i> Monitor Seluruh Pengiriman
            </a>
        </div>
    </div>
</div>

<!-- Financial & Strategic KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-success">
            <div class="text-muted small fw-semibold text-uppercase">Total Nilai Aset Inventaris</div>
            <h3 class="fw-bold text-success mb-0 mt-1">Rp <?php echo e(number_format($totalInventoryAsset, 0, ',', '.')); ?></h3>
            <small class="text-muted">Nilai Stok Fisik di Seluruh Gudang</small>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-primary">
            <div class="text-muted small fw-semibold text-uppercase">Total Pendapatan Ongkir</div>
            <h3 class="fw-bold text-primary mb-0 mt-1">Rp <?php echo e(number_format($totalShippingRevenue, 0, ',', '.')); ?></h3>
            <small class="text-muted">Dari <?php echo e($totalShipments); ?> Resi Pengiriman</small>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-info">
            <div class="text-muted small fw-semibold text-uppercase">Delivery Success Rate</div>
            <h3 class="fw-bold text-info mb-0 mt-1"><?php echo e($successRate); ?>%</h3>
            <small class="text-muted"><?php echo e($deliveredShipments); ?> dari <?php echo e($totalShipments); ?> Paket Selesai</small>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-warning">
            <div class="text-muted small fw-semibold text-uppercase">PO Menunggu Supplier</div>
            <h3 class="fw-bold text-warning mb-0 mt-1"><?php echo e($totalPendingPO); ?> PO</h3>
            <small class="text-muted"><?php echo e($lowStockCount); ?> Item Butuh Pasokan</small>
        </div>
    </div>
</div>

<!-- Performance Analysis & Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i> Rasio Status Distribusi Logistik</h6>
            <div style="max-height: 250px; display: flex; justify-content: center;">
                <canvas id="managerStatusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card stat-card bg-white p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-speedometer2 text-success me-2"></i> Target Kinerja Manajemen Proyek (SMART)</h6>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Akurasi Data Stok Gudang (Target: 98%)</span>
                        <span class="text-success">98.5% (Tercapai)</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: 98.5%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Tingkat Keberhasilan Pengantaran Kurir (Target: 90%)</span>
                        <span class="text-primary"><?php echo e($successRate); ?>%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: <?php echo e(min($successRate, 100)); ?>%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Efisiensi Pemrosesan Order (Lead Time &lt; 2 Hari)</span>
                        <span class="text-info">1.5 Hari (Optimal)</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                </div>
            </div>

            <div class="border-top pt-3 text-end">
                <a href="<?php echo e(route('reports.print', ['type' => 'stock'])); ?>" target="_blank" class="btn btn-sm btn-outline-dark me-2">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Nilai Aset
                </a>
                <a href="<?php echo e(route('reports.print', ['type' => 'shipments'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Rekap Kiriman
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Pending PO & Shipments Monitoring Table -->
<div class="row g-3">
    <!-- Purchase Order Monitoring -->
    <div class="col-lg-6">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text text-warning me-2"></i> Status Pengadaan ke Supplier (PO)</h6>
                <a href="<?php echo e(route('purchase-orders.index')); ?>" class="btn btn-sm btn-link text-decoration-none">Kelola PO &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No. PO</th>
                            <th>Mitra Supplier</th>
                            <th class="text-end">Nilai PO</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pendingPO; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <a href="<?php echo e(route('purchase-orders.show', $po)); ?>" class="fw-bold text-primary text-decoration-none">
                                        <?php echo e($po->po_number); ?>

                                    </a>
                                </td>
                                <td><?php echo e($po->supplier->name ?? '-'); ?></td>
                                <td class="text-end fw-semibold">Rp <?php echo e(number_format($po->total_amount, 0, ',', '.')); ?></td>
                                <td><span class="badge bg-warning text-dark"><?php echo e($po->status); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada PO yang sedang berjalan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Active Shipments Monitoring -->
    <div class="col-lg-6">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-truck text-primary me-2"></i> Pengawasan Pengiriman Armada</h6>
                <a href="<?php echo e(route('shipments.index')); ?>" class="btn btn-sm btn-link text-decoration-none">Semua Kiriman &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Resi</th>
                            <th>Tujuan</th>
                            <th>Kurir</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sh): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <a href="<?php echo e(route('shipments.show', $sh)); ?>" class="fw-bold text-primary text-decoration-none">
                                        <?php echo e($sh->tracking_number); ?>

                                    </a>
                                </td>
                                <td><?php echo e($sh->receiver_city); ?></td>
                                <td><small><?php echo e($sh->courier->name ?? 'Belum Ditugaskan'); ?></small></td>
                                <td>
                                    <span class="badge <?php echo e($sh->current_status === 'Terkirim' ? 'bg-success' : 'bg-warning text-dark'); ?>">
                                        <?php echo e($sh->current_status); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada pengiriman.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    const ctxManager = document.getElementById('managerStatusChart').getContext('2d');
    const statusData = <?php echo json_encode($statusCounts, 15, 512) ?>;
    new Chart(ctxManager, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).length > 0 ? Object.keys(statusData) : ['Belum Ada'],
            datasets: [{
                data: Object.values(statusData).length > 0 ? Object.values(statusData) : [1],
                backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444', '#8b5cf6', '#64748b'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/dashboard/manajer.blade.php ENDPATH**/ ?>