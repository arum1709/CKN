@extends('layouts.app')

@section('title', 'Dashboard Kurir')
@section('page_title', 'Tugas & Rute Pengantaran Kurir')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card stat-card bg-primary text-white p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-1"><i class="bi bi-person-badge me-2"></i> Halo, {{ Auth::user()->name }}!</h4>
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
            <h2 class="fw-bold text-dark mb-0 mt-1">{{ $myTotalShipments }}</h2>
            <small class="text-muted">Semua Penugasan</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-warning">
            <div class="text-muted small fw-semibold text-uppercase">Sedang Diantar</div>
            <h2 class="fw-bold text-warning mb-0 mt-1">{{ $myOnDelivery }}</h2>
            <small class="text-muted">Dalam Perjalanan</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-info">
            <div class="text-muted small fw-semibold text-uppercase">Menunggu Diantar</div>
            <h2 class="fw-bold text-info mb-0 mt-1">{{ $myPending }}</h2>
            <small class="text-muted">Siap Berangkat</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-success">
            <div class="text-muted small fw-semibold text-uppercase">Sukses Terkirim</div>
            <h2 class="fw-bold text-success mb-0 mt-1">{{ $myDelivered }}</h2>
            <small class="text-muted">Paket Selesai</small>
        </div>
    </div>
</div>

<!-- Courier Shipment Task List -->
<div class="card stat-card bg-white">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-card-checklist text-primary me-2"></i> Daftar Paket Tugas Saya</h5>
        <span class="badge bg-primary-subtle text-primary">{{ $myShipments->total() }} Resi</span>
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
                @forelse($myShipments as $s)
                    <tr>
                        <td>
                            <a href="{{ route('shipments.show', $s) }}" class="fw-bold text-primary text-decoration-none fs-6">
                                {{ $s->tracking_number }}
                            </a>
                            <div class="text-muted small">{{ $s->service_type }} ({{ $s->total_weight }} kg)</div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $s->receiver_name }}</div>
                            <div class="small text-secondary">{{ $s->receiver_address }}, {{ $s->receiver_city }}</div>
                        </td>
                        <td>
                            <a href="tel:{{ $s->receiver_phone }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-telephone-fill me-1"></i> {{ $s->receiver_phone }}
                            </a>
                        </td>
                        <td>
                            @if($s->current_status === 'Terkirim')
                                <span class="badge bg-success"><i class="bi bi-check2-circle"></i> Terkirim</span>
                            @elseif($s->current_status === 'Sedang Diantar Kurir')
                                <span class="badge bg-warning text-dark"><i class="bi bi-truck"></i> Sedang Diantar</span>
                            @else
                                <span class="badge bg-info">{{ $s->current_status }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('shipments.show', $s) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-arrow-repeat me-1"></i> Update Status / Tanda Terima
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-check-circle text-success fs-1 d-block mb-2"></i>
                            Saat ini belum ada tugas paket yang dialokasikan kepada Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($myShipments->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $myShipments->links() }}
        </div>
    @endif
</div>
@endsection
