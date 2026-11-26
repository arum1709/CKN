@extends('layouts.app')

@section('title', 'Manajemen Pengiriman')
@section('page_title', 'Pengiriman Paket & Resi Logistik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Surat Jalan & Resi Pengiriman</h4>
        <small class="text-muted">Kelola pengiriman barang, update status timeline, penugasan kurir, dan cetak surat jalan</small>
    </div>
    @if(in_array(Auth::user()->role, ['admin', 'staff_gudang']))
        <a href="{{ route('shipments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Buat Resi Pengiriman Baru
        </a>
    @endif
</div>

<!-- Search & Status Filter -->
<div class="card stat-card bg-white p-3 mb-4">
    <form action="{{ route('shipments.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari No. Resi, Pengirim, atau Penerima..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Semua Status Pengiriman --</option>
                @foreach($statuses as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
            @endif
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
                @forelse($shipments as $s)
                    <tr>
                        <td>
                            <a href="{{ route('shipments.show', $s) }}" class="fw-bold text-primary text-decoration-none">
                                {{ $s->tracking_number }}
                            </a>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $s->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $s->service_type }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $s->sender_name }}</div>
                            <div class="text-muted small">{{ $s->sender_city }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $s->receiver_name }}</div>
                            <div class="text-muted small">{{ $s->receiver_city }}</div>
                        </td>
                        <td>
                            @if($s->courier)
                                <div class="small fw-semibold text-dark"><i class="bi bi-person"></i> {{ $s->courier->name }}</div>
                            @else
                                <span class="badge bg-secondary-subtle text-muted">Belum Ditugaskan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="fw-semibold">{{ $s->total_weight }} kg</div>
                            <div class="text-muted small">Rp {{ number_format($s->shipping_cost, 0, ',', '.') }} ({{ $s->payment_status }})</div>
                        </td>
                        <td>
                            @if($s->current_status === 'Terkirim')
                                <span class="badge bg-success"><i class="bi bi-check2-circle"></i> Terkirim</span>
                            @elseif(str_contains($s->current_status, 'Perjalanan') || str_contains($s->current_status, 'Diantar'))
                                <span class="badge bg-warning text-dark"><i class="bi bi-truck"></i> {{ $s->current_status }}</span>
                            @else
                                <span class="badge bg-info"><i class="bi bi-clock"></i> {{ $s->current_status }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('shipments.show', $s) }}" class="btn btn-outline-primary" title="Tracking & Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(in_array(Auth::user()->role, ['admin', 'staff_gudang']))
                                    <a href="{{ route('shipments.print', $s) }}" target="_blank" class="btn btn-outline-dark" title="Cetak Surat Jalan">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pengiriman paket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($shipments->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $shipments->links() }}
        </div>
    @endif
</div>
@endsection
