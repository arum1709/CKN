<?php $__env->startSection('title', 'Laporan Operasional'); ?>
<?php $__env->startSection('page_title', 'Pusat Laporan & Rekapitulasi Data'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Laporan & Rekapitulasi Operasional</h4>
        <small class="text-muted">Filter laporan stok fisik, mutasi masuk/keluar, dan rekap pengiriman ekspedisi</small>
    </div>
    <?php if(request()->anyFilled(['type'])): ?>
        <a href="<?php echo e(route('reports.print', request()->all())); ?>" target="_blank" class="btn btn-dark">
            <i class="bi bi-printer me-1"></i> Cetak Laporan (Print / PDF)
        </a>
    <?php endif; ?>
</div>

<!-- Report Navigation Tabs -->
<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item">
        <a class="nav-link <?php echo e($reportType === 'stock' ? 'active' : 'bg-white'); ?>" href="<?php echo e(route('reports.index', ['type' => 'stock'])); ?>">
            <i class="bi bi-boxes me-1"></i> Laporan Stok Barang
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e($reportType === 'movements' ? 'active' : 'bg-white'); ?>" href="<?php echo e(route('reports.index', ['type' => 'movements'])); ?>">
            <i class="bi bi-arrow-left-right me-1"></i> Laporan Mutasi Keluar/Masuk
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e($reportType === 'shipments' ? 'active' : 'bg-white'); ?>" href="<?php echo e(route('reports.index', ['type' => 'shipments'])); ?>">
            <i class="bi bi-truck me-1"></i> Laporan Pengiriman Logistik
        </a>
    </li>
</ul>

<!-- Filter Bar -->
<div class="card stat-card bg-white p-3 mb-4">
    <form action="<?php echo e(route('reports.index')); ?>" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="type" value="<?php echo e($reportType); ?>">
        <div class="col-md-5">
            <select name="warehouse_id" class="form-select">
                <option value="">-- Semua Gudang --</option>
                <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wh): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($wh->id); ?>" <?php echo e(request('warehouse_id') == $wh->id ? 'selected' : ''); ?>>
                        <?php echo e($wh->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <?php if($reportType === 'movements'): ?>
            <div class="col-md-5">
                <select name="movement_type" class="form-select">
                    <option value="">-- Semua Jenis Mutasi --</option>
                    <option value="in" <?php echo e(request('movement_type') === 'in' ? 'selected' : ''); ?>>Barang Masuk (Inbound)</option>
                    <option value="out" <?php echo e(request('movement_type') === 'out' ? 'selected' : ''); ?>>Barang Keluar (Outbound)</option>
                    <option value="adjustment" <?php echo e(request('movement_type') === 'adjustment' ? 'selected' : ''); ?>>Opname Fisik</option>
                </select>
            </div>
        <?php elseif($reportType === 'shipments'): ?>
            <div class="col-md-5">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status Kiriman --</option>
                    <option value="Terkirim" <?php echo e(request('status') === 'Terkirim' ? 'selected' : ''); ?>>Terkirim</option>
                    <option value="Sedang Diantar Kurir" <?php echo e(request('status') === 'Sedang Diantar Kurir' ? 'selected' : ''); ?>>Sedang Diantar Kurir</option>
                    <option value="Diterima di Gudang Asal" <?php echo e(request('status') === 'Diterima di Gudang Asal' ? 'selected' : ''); ?>>Diterima di Gudang Asal</option>
                </select>
            </div>
        <?php else: ?>
            <div class="col-md-5">
                <input type="text" class="form-control" placeholder="Laporan Stok Menyeluruh" disabled>
            </div>
        <?php endif; ?>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Tampilkan</button>
        </div>
    </form>
</div>

<!-- Report Content Table -->
<div class="card stat-card bg-white">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <?php if($reportType === 'stock'): ?> Rekapitulasi Posisi Stok Gudang
            <?php elseif($reportType === 'movements'): ?> Rekapitulasi Mutasi Stok Inbound / Outbound
            <?php else: ?> Rekapitulasi Resi Pengiriman Barang
            <?php endif; ?>
        </h6>
        <a href="<?php echo e(route('reports.print', request()->all())); ?>" target="_blank" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-printer me-1"></i> Print Laporan
        </a>
    </div>

    <div class="table-responsive">
        <?php if($reportType === 'stock' && $stockData): ?>
            <table class="table table-hover table-custom mb-0">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Gudang / Rak</th>
                        <th class="text-center">Stok Min</th>
                        <th class="text-center">Stok Saat Ini</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $totalAsset = 0; ?>
                    <?php $__currentLoopData = $stockData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $sub = $s->current_stock * $s->unit_price; $totalAsset += $sub; ?>
                        <tr>
                            <td><code><?php echo e($s->sku); ?></code></td>
                            <td class="fw-semibold"><?php echo e($s->name); ?></td>
                            <td><?php echo e($s->category); ?></td>
                            <td><?php echo e($s->warehouse->name); ?></td>
                            <td class="text-center"><?php echo e($s->minimum_stock); ?> <?php echo e($s->unit); ?></td>
                            <td class="text-center fw-bold <?php echo e($s->isLowStock() ? 'text-danger' : 'text-success'); ?>">
                                <?php echo e($s->current_stock); ?> <?php echo e($s->unit); ?>

                            </td>
                            <td class="text-end">Rp <?php echo e(number_format($s->unit_price, 0, ',', '.')); ?></td>
                            <td class="text-end fw-semibold">Rp <?php echo e(number_format($sub, 0, ',', '.')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="7" class="text-end fs-6">TOTAL NILAI ASET INVENTARIS:</th>
                        <th class="text-end fs-6 text-primary">Rp <?php echo e(number_format($totalAsset, 0, ',', '.')); ?></th>
                    </tr>
                </tfoot>
            </table>
        <?php elseif($reportType === 'movements' && $movementData): ?>
            <table class="table table-hover table-custom mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>No. Ref</th>
                        <th>Barang</th>
                        <th>Gudang</th>
                        <th class="text-center">Jenis</th>
                        <th class="text-center">Jumlah</th>
                        <th>Asal / Tujuan</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $movementData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($m->created_at->format('d/m/Y H:i')); ?></td>
                            <td><code><?php echo e($m->reference_no); ?></code></td>
                            <td class="fw-semibold"><?php echo e($m->item->name ?? '-'); ?></td>
                            <td><?php echo e($m->warehouse->name ?? '-'); ?></td>
                            <td class="text-center">
                                <span class="badge <?php echo e($m->type === 'in' ? 'bg-success' : ($m->type === 'out' ? 'bg-danger' : 'bg-secondary')); ?>">
                                    <?php echo e(strtoupper($m->type)); ?>

                                </span>
                            </td>
                            <td class="text-center fw-bold"><?php echo e($m->quantity); ?></td>
                            <td><?php echo e($m->source_destination); ?></td>
                            <td><?php echo e($m->user->name ?? 'Sistem'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php elseif($reportType === 'shipments' && $shipmentData): ?>
            <table class="table table-hover table-custom mb-0">
                <thead>
                    <tr>
                        <th>No. Resi</th>
                        <th>Tgl Kirim</th>
                        <th>Pengirim</th>
                        <th>Penerima & Kota</th>
                        <th class="text-center">Berat</th>
                        <th class="text-end">Ongkir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $totalOngkir = 0; ?>
                    <?php $__currentLoopData = $shipmentData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sh): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $totalOngkir += $sh->shipping_cost; ?>
                        <tr>
                            <td><code><?php echo e($sh->tracking_number); ?></code></td>
                            <td><?php echo e($sh->created_at->format('d/m/Y')); ?></td>
                            <td><?php echo e($sh->sender_name); ?></td>
                            <td><?php echo e($sh->receiver_name); ?> (<?php echo e($sh->receiver_city); ?>)</td>
                            <td class="text-center"><?php echo e($sh->total_weight); ?> kg</td>
                            <td class="text-end">Rp <?php echo e(number_format($sh->shipping_cost, 0, ',', '.')); ?></td>
                            <td><span class="badge bg-secondary"><?php echo e($sh->current_status); ?></span></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="5" class="text-end fs-6">TOTAL PENDAPATAN ONGKOS KIRIM:</th>
                        <th class="text-end fs-6 text-success">Rp <?php echo e(number_format($totalOngkir, 0, ',', '.')); ?></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas\resources\views/reports/index.blade.php ENDPATH**/ ?>