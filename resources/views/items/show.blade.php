@extends('layouts.app')

@section('title', 'Detail Barang: ' . $item->name)
@section('page_title', 'Detail Barang & Riwayat Mutasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Inventaris
        </a>
        <h4 class="fw-bold mb-0 text-dark">{{ $item->name }}</h4>
        <span class="badge bg-secondary-subtle text-dark">SKU: {{ $item->sku }}</span>
        @if($item->barcode)
            <span class="badge bg-light text-muted border"><i class="bi bi-upc"></i> {{ $item->barcode }}</span>
        @endif
    </div>

    <!-- Action Buttons for Quick Mutations -->
    <div class="d-flex gap-2">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalStockIn">
            <i class="bi bi-arrow-down-left-circle me-1"></i> Barang Masuk (Inbound)
        </button>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalStockOut">
            <i class="bi bi-arrow-up-right-circle me-1"></i> Barang Keluar (Outbound)
        </button>
        <button class="btn btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#modalAdjust">
            <i class="bi bi-sliders me-1"></i> Opname Fisik
        </button>
        <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-secondary">
            <i class="bi bi-pencil"></i>
        </a>
    </div>
</div>

<!-- Details & Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Status Inventaris</h6>
            
            <div class="text-center py-3 mb-3 rounded-3 {{ $item->isLowStock() ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                <div class="small fw-semibold text-uppercase">Stok Saat Ini</div>
                <h1 class="display-5 fw-bold mb-0">{{ $item->current_stock }}</h1>
                <div class="small fw-semibold">{{ $item->unit }}</div>
                @if($item->isLowStock())
                    <div class="badge bg-danger mt-2">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Stok di Bawah Batas Minimum!
                    </div>
                @endif
            </div>

            <div class="small">
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Batas Minimum:</span>
                    <span class="fw-bold">{{ $item->minimum_stock }} {{ $item->unit }}</span>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Harga Satuan:</span>
                    <span class="fw-bold">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted">Total Nilai Aset:</span>
                    <span class="fw-bold text-primary">Rp {{ number_format($item->current_stock * $item->unit_price, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Berat Barang:</span>
                    <span class="fw-bold">{{ $item->weight_kg }} kg / {{ $item->unit }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Spesifikasi & Lokasi Fisik</h6>
            
            <div class="row g-3 small mb-4">
                <div class="col-sm-6">
                    <div class="text-muted">Gudang Penyimpanan:</div>
                    <div class="fw-bold fs-6">{{ $item->warehouse->name }}</div>
                    <div class="text-secondary">{{ $item->warehouse->address }}, {{ $item->warehouse->city }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Zonasi & Kode Rak:</div>
                    <div class="fw-bold fs-6">{{ $item->zone->zone_name ?? 'Zona Terbuka' }}</div>
                    <span class="badge bg-light text-dark border">{{ $item->zone->rack_code ?? 'Tanpa Rak' }}</span>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Kategori:</div>
                    <div class="fw-semibold">{{ $item->category }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Status:</div>
                    <span class="badge {{ $item->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $item->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="col-12">
                    <div class="text-muted">Catatan Deskripsi:</div>
                    <div>{{ $item->description ?? 'Tidak ada catatan khusus.' }}</div>
                </div>
            </div>

            <!-- Quick stock alert -->
            @if($item->isLowStock())
                <div class="alert alert-warning mb-0 small">
                    <i class="bi bi-info-circle-fill me-1"></i> Sistem merekomendasikan untuk segera membuat <strong>Purchase Order (PO)</strong> ke supplier untuk melakukan restock barang ini.
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Stock Movement Logs for this Item -->
<div class="card stat-card bg-white">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Mutasi Stok Barang Ini</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>Waktu / Tanggal</th>
                    <th>No. Referensi</th>
                    <th class="text-center">Jenis Mutasi</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-center">Stok Awal &rarr; Akhir</th>
                    <th>Asal / Tujuan / Keterangan</th>
                    <th>Operator</th>
                </tr>
            </thead>
            <tbody>
                @forelse($item->stockMovements as $sm)
                    <tr>
                        <td class="small text-muted">{{ $sm->created_at->format('d/m/Y H:i') }}</td>
                        <td><code>{{ $sm->reference_no }}</code></td>
                        <td class="text-center">
                            @if($sm->type === 'in')
                                <span class="badge bg-success">Masuk</span>
                            @elseif($sm->type === 'out')
                                <span class="badge bg-danger">Keluar</span>
                            @else
                                <span class="badge bg-warning text-dark">Opname Fisik</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold {{ $sm->type === 'in' ? 'text-success' : ($sm->type === 'out' ? 'text-danger' : 'text-dark') }}">
                            {{ $sm->type === 'in' ? '+' : ($sm->type === 'out' ? '-' : '') }}{{ $sm->quantity }} {{ $item->unit }}
                        </td>
                        <td class="text-center small">{{ $sm->stock_before }} &rarr; <strong>{{ $sm->stock_after }}</strong></td>
                        <td class="small">
                            <div>{{ $sm->source_destination }}</div>
                            @if($sm->notes) <small class="text-muted">{{ $sm->notes }}</small> @endif
                        </td>
                        <td class="small text-muted">{{ $sm->user->name ?? 'Sistem' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat mutasi stok untuk barang ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Stock In -->
<div class="modal fade" id="modalStockIn" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('items.stock-in', $item) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-arrow-down-left-circle me-1"></i> Barang Masuk (Inbound)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Catat penerimaan fisik barang ke dalam gudang. Stok otomatis bertambah.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jumlah Masuk ({{ $item->unit }}) <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" min="1" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sumber / Asal Barang <span class="text-danger">*</span></label>
                        <input type="text" name="source" class="form-control" placeholder="Contoh: Supplier PT Maju / PO-2025-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Catatan penerimaan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Barang Masuk</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Stock Out -->
<div class="modal fade" id="modalStockOut" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('items.stock-out', $item) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-arrow-up-right-circle me-1"></i> Barang Keluar (Outbound)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Catat pengeluaran fisik barang dari gudang. Stok otomatis berkurang.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jumlah Keluar ({{ $item->unit }}) <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" min="1" max="{{ $item->current_stock }}" required autofocus>
                        <small class="text-muted">Maksimal pengeluaran: {{ $item->current_stock }} {{ $item->unit }}</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tujuan Pengeluaran <span class="text-danger">*</span></label>
                        <input type="text" name="destination" class="form-control" placeholder="Contoh: Pengiriman Resi CKN-xxx / Penjualan Ritel" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Keterangan pengeluaran..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan Barang Keluar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Adjust Stock -->
<div class="modal fade" id="modalAdjust" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('items.adjust-stock', $item) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold"><i class="bi bi-sliders me-1"></i> Penyesuaian Stok (Stock Opname)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Gunakan form ini untuk menyelaraskan jumlah data sistem dengan hasil perhitungan fisik di gudang.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jumlah Fisik Sebenarnya ({{ $item->unit }}) <span class="text-danger">*</span></label>
                        <input type="number" name="actual_stock" class="form-control" value="{{ $item->current_stock }}" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Penyesuaian <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="Contoh: Hasil stock opname bulanan / barang rusak / selisih hitung" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Penyesuaian</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
