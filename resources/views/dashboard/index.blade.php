@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard KPI & Operasional')

@section('content')
<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Item Stok</div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalItems }}</h3>
                    <small class="text-success"><i class="bi bi-box-seam"></i> Master Barang</small>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle fs-3">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Stok Menipis / Kritis</div>
                    <h3 class="fw-bold mb-0 {{ $totalLowStock > 0 ? 'text-danger' : 'text-success' }}">{{ $totalLowStock }}</h3>
                    <small class="text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Perlu Reorder</small>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-circle fs-3">
                    <i class="bi bi-bell-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Pengiriman Aktif</div>
                    <h3 class="fw-bold mb-0 text-warning">{{ $activeShipments }}</h3>
                    <small class="text-muted"><i class="bi bi-truck"></i> Sedang Berjalan</small>
                </div>
                <div class="bg-warning-subtle text-warning p-3 rounded-circle fs-3">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Paket Sukses Terkirim</div>
                    <h3 class="fw-bold mb-0 text-success">{{ $deliveredShipments }}</h3>
                    <small class="text-muted">Dari total {{ $totalShipments }} resi</small>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle fs-3">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Warning Alert if any -->
@if($totalLowStock > 0)
    <div class="card border-danger mb-4 shadow-sm">
        <div class="card-header bg-danger text-white d-flex align-items-center justify-content-between">
            <div class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> PERINGATAN: Terdapat {{ $totalLowStock }} barang dengan stok mendekati / di bawah batas minimum!</div>
            <a href="{{ route('items.index', ['filter' => 'low_stock']) }}" class="btn btn-sm btn-light text-danger fw-semibold">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nama Barang</th>
                            <th>Gudang / Lokasi</th>
                            <th class="text-center">Stok Minimum</th>
                            <th class="text-center">Stok Saat Ini</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockItems->take(4) as $item)
                            <tr>
                                <td><code>{{ $item->sku }}</code></td>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                <td>{{ $item->warehouse->name }} ({{ $item->zone->zone_name ?? 'Zona Umum' }})</td>
                                <td class="text-center text-muted">{{ $item->minimum_stock }} {{ $item->unit }}</td>
                                <td class="text-center"><span class="badge bg-danger">{{ $item->current_stock }} {{ $item->unit }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-plus-circle me-1"></i> Restock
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

<!-- Charts & Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i> Distribusi Status Pengiriman</h6>
            <div style="max-height: 260px; display: flex; justify-content: center;">
                <canvas id="shipmentStatusChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card stat-card bg-white p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-building-check text-success me-2"></i> Ringkasan Jaringan Logistik</h6>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span><i class="bi bi-buildings text-muted me-2"></i> Total Gudang Aktif</span>
                        <span class="badge bg-primary rounded-pill">{{ $totalWarehouses }} Gudang</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span><i class="bi bi-shop text-muted me-2"></i> Mitra Supplier Terdaftar</span>
                        <span class="badge bg-info rounded-pill">{{ $totalSuppliers }} Supplier</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span><i class="bi bi-truck text-muted me-2"></i> Tingkat Pengiriman Sukses</span>
                        <span class="badge bg-success rounded-pill">
                            {{ $totalShipments > 0 ? round(($deliveredShipments / $totalShipments) * 100, 1) : 0 }}%
                        </span>
                    </div>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top">
                <a href="{{ route('shipments.create') }}" class="btn btn-primary btn-sm me-2">
                    <i class="bi bi-plus-circle me-1"></i> Buat Resi Pengiriman
                </a>
                <a href="{{ route('items.create') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-seam me-1"></i> Tambah Barang Baru
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Shipments & Stock Movements Tables -->
<div class="row g-3">
    <!-- Recent Shipments -->
    <div class="col-lg-6">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-truck me-2 text-primary"></i> Pengiriman Terbaru</h6>
                <a href="{{ route('shipments.index') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No. Resi</th>
                            <th>Penerima & Kota</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentShipments as $s)
                            <tr>
                                <td>
                                    <a href="{{ route('shipments.show', $s) }}" class="fw-semibold text-primary text-decoration-none">
                                        {{ $s->tracking_number }}
                                    </a>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $s->service_type }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $s->receiver_name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $s->receiver_city }}</div>
                                </td>
                                <td>
                                    @if($s->current_status === 'Terkirim')
                                        <span class="badge bg-success">{{ $s->current_status }}</span>
                                    @elseif(str_contains($s->current_status, 'Perjalanan') || str_contains($s->current_status, 'Diantar'))
                                        <span class="badge bg-warning text-dark">{{ $s->current_status }}</span>
                                    @else
                                        <span class="badge bg-info">{{ $s->current_status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada pengiriman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Stock Movements -->
    <div class="col-lg-6">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-left-right me-2 text-success"></i> Aktivitas Mutasi Stok Terkini</h6>
                <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No. Ref</th>
                            <th>Barang</th>
                            <th class="text-center">Jenis</th>
                            <th class="text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $m)
                            <tr>
                                <td>
                                    <code class="text-dark">{{ $m->reference_no }}</code>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $m->created_at->format('d/m H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $m->item->name ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $m->source_destination }}</div>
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
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada aktivitas mutasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('shipmentStatusChart').getContext('2d');
    const statusData = @json($statusCounts);

    const labels = Object.keys(statusData);
    const data = Object.values(statusData);

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels.length > 0 ? labels : ['Belum Ada Data'],
            datasets: [{
                data: data.length > 0 ? data : [1],
                backgroundColor: [
                    '#38bdf8', '#fbbf24', '#34d399', '#f87171', '#a78bfa', '#94a3b8'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        font: { size: 11 }
                    }
                }
            }
        }
    });
</script>
@endsection
