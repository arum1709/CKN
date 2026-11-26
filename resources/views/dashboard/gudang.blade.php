@extends('layouts.app')

@section('title', 'Dashboard Gudang')
@section('page_title', 'Terminal Operasional Gudang & Inventaris')

@section('content')
<!-- Welcome Header -->
<div class="card stat-card text-white p-4 mb-4" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-boxes me-2"></i> Portal Operasional Gudang — {{ Auth::user()->name }}</h4>
            <p class="mb-0 text-white-50">Kontrol arus barang masuk, barang keluar, penataan zonasi rak, dan stock opname fisik.</p>
        </div>
        <div class="badge bg-white text-success px-3 py-2 fs-6">
            <i class="bi bi-shield-check me-1"></i> Staff Gudang Aktif
        </div>
    </div>
</div>

<!-- Quick Action Buttons for Warehouse Officer -->
<div class="card stat-card bg-white p-3 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="fw-bold text-dark"><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Aksi Cepat Operasional:</span>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('items.index') }}" class="btn btn-sm btn-success">
                <i class="bi bi-arrow-down-left-circle me-1"></i> Input Barang Masuk (Inbound)
            </a>
            <a href="{{ route('items.index') }}" class="btn btn-sm btn-danger">
                <i class="bi bi-arrow-up-right-circle me-1"></i> Input Barang Keluar (Outbound)
            </a>
            <a href="{{ route('items.index') }}" class="btn btn-sm btn-warning text-dark">
                <i class="bi bi-sliders me-1"></i> Opname Fisik Rak
            </a>
            <a href="{{ route('warehouses.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-building me-1"></i> Atur Zonasi & Rak
            </a>
        </div>
    </div>
</div>

<!-- KPI Metrics Cards for Warehouse -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Master SKU</div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalItems }}</h2>
                    <small class="text-muted">Item Barang Gudang</small>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle fs-3">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Stok Kritis / Menipis</div>
                    <h2 class="fw-bold mb-0 text-danger">{{ $totalLowStock }}</h2>
                    <small class="text-danger fw-semibold"><i class="bi bi-exclamation-triangle-fill"></i> Perlu Restock Segera</small>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-circle fs-3">
                    <i class="bi bi-bell-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Barang Masuk Hari Ini</div>
                    <h2 class="fw-bold mb-0 text-success">+{{ $movementsTodayIn }}</h2>
                    <small class="text-muted">Total Unit Masuk</small>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle fs-3">
                    <i class="bi bi-arrow-down-left"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Barang Keluar Hari Ini</div>
                    <h2 class="fw-bold mb-0 text-danger">-{{ $movementsTodayOut }}</h2>
                    <small class="text-muted">Total Unit Keluar</small>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-circle fs-3">
                    <i class="bi bi-arrow-up-right"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Priority Alert for Warehouse Staff -->
@if($totalLowStock > 0)
    <div class="card border-danger mb-4 shadow-sm">
        <div class="card-header bg-danger text-white d-flex align-items-center justify-content-between py-2">
            <div class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> PERINGATAN GUDANG: Terdapat {{ $totalLowStock }} item barang dengan stok menipis / kritis!</div>
            <a href="{{ route('items.index', ['filter' => 'low_stock']) }}" class="btn btn-sm btn-light text-danger fw-semibold">Lihat Semua di Katalog</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nama Barang</th>
                            <th>Lokasi Rak Gudang</th>
                            <th class="text-center">Batas Minimum</th>
                            <th class="text-center">Stok Fisik Saat Ini</th>
                            <th class="text-end">Aksi Gudang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockItems as $it)
                            <tr>
                                <td><code>{{ $it->sku }}</code></td>
                                <td class="fw-bold text-dark">{{ $it->name }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $it->warehouse->name }}</span>
                                    <small class="text-muted">({{ $it->zone->rack_code ?? 'Tanpa Rak' }})</small>
                                </td>
                                <td class="text-center text-muted">{{ $it->minimum_stock }} {{ $it->unit }}</td>
                                <td class="text-center">
                                    <span class="badge bg-danger fs-6 px-3 py-1">{{ $it->current_stock }} {{ $it->unit }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('items.show', $it) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i> Restock Masuk
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

<!-- Row: Warehouses & Recent Movements -->
<div class="row g-3">
    <!-- Warehouse Facilities List -->
    <div class="col-lg-5">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-building me-2 text-primary"></i> Fasilitas Gudang & Zonasi Rak</h6>
                <a href="{{ route('warehouses.index') }}" class="btn btn-sm btn-link text-decoration-none">Kelola Gudang &rarr;</a>
            </div>
            <div class="p-3">
                @foreach($warehouses as $wh)
                    <div class="border rounded-3 p-3 mb-2 bg-light">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="fw-bold text-dark">{{ $wh->name }}</span>
                            <span class="badge bg-primary">{{ $wh->code }}</span>
                        </div>
                        <div class="small text-muted mb-2"><i class="bi bi-geo-alt text-danger"></i> {{ $wh->city }}</div>
                        <div class="d-flex justify-content-between small border-top pt-2">
                            <span>Kapasitas: <strong>{{ number_format($wh->capacity_m3, 0) }} m³</strong></span>
                            <span>Zonasi/Rak: <span class="badge bg-info text-dark">{{ $wh->zones_count }} Rak</span></span>
                            <span>SKU: <strong>{{ $wh->items_count }} Item</strong></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Stock Movements -->
    <div class="col-lg-7">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-2 text-success"></i> Aktivitas Mutasi Keluar / Masuk Terkini</h6>
                <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No. Ref</th>
                            <th>Nama Barang</th>
                            <th class="text-center">Jenis</th>
                            <th class="text-center">Qty</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $m)
                            <tr>
                                <td>
                                    <code>{{ $m->reference_no }}</code>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $m->created_at->format('d/m H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $m->item->name ?? '-' }}</div>
                                    <small class="text-muted">{{ $m->source_destination }}</small>
                                </td>
                                <td class="text-center">
                                    @if($m->type === 'in')
                                        <span class="badge bg-success">Masuk</span>
                                    @elseif($m->type === 'out')
                                        <span class="badge bg-danger">Keluar</span>
                                    @else
                                        <span class="badge bg-secondary">Opname</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold {{ $m->type === 'in' ? 'text-success' : ($m->type === 'out' ? 'text-danger' : 'text-dark') }}">
                                    {{ $m->type === 'in' ? '+' : ($m->type === 'out' ? '-' : '') }}{{ $m->quantity }}
                                </td>
                                <td class="small text-muted">{{ $m->user->name ?? 'Sistem' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas mutasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
