@extends('layouts.app')

@section('title', 'Manajemen Gudang')
@section('page_title', 'Master Data Gudang & Zonasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Gudang Penyimpanan</h4>
        <small class="text-muted">Kelola lokasi gudang logistik, kapasitas, dan pembagian zona rak</small>
    </div>
    @if(in_array(Auth::user()->role, ['admin', 'staff_gudang']))
        <a href="{{ route('warehouses.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Gudang Baru
        </a>
    @endif
</div>

<div class="row g-3">
    @forelse($warehouses as $w)
        <div class="col-lg-4 col-md-6">
            <div class="card stat-card bg-white h-100 border-0 shadow-sm">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary-subtle text-primary fw-bold">{{ $w->code }}</span>
                            <span class="badge {{ $w->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $w->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ $w->name }}</h5>
                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1 text-danger"></i> {{ $w->city }}</p>
                        <p class="small text-secondary mb-3">{{ $w->address }}</p>

                        <div class="border-top pt-2 small">
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Kepala Gudang:</span>
                                <span class="fw-semibold">{{ $w->manager_name ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Kapasitas:</span>
                                <span class="fw-semibold">{{ number_format($w->capacity_m3, 0) }} m³</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Jumlah Zona & Rak:</span>
                                <span class="badge bg-info-subtle text-info fw-bold">{{ $w->zones_count }} Zona</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Varian Barang Disimpan:</span>
                                <span class="badge bg-secondary-subtle text-dark fw-bold">{{ $w->items_count }} SKU</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top d-flex gap-2">
                        <a href="{{ route('warehouses.show', $w) }}" class="btn btn-outline-primary btn-sm flex-fill">
                            <i class="bi bi-eye me-1"></i> Zonasi & Rak
                        </a>
                        @if(in_array(Auth::user()->role, ['admin', 'staff_gudang']))
                            <a href="{{ route('warehouses.edit', $w) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center bg-white text-muted">
                Belum ada data gudang yang tercatat. Silakan tambahkan gudang pertama.
            </div>
        </div>
    @endforelse
</div>
@endsection
