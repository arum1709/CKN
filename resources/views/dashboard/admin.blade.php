@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Control Panel Administrator Sistem')

@section('content')
<!-- Welcome Header -->
<div class="card stat-card text-white p-4 mb-4" style="background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill me-2"></i> Administrator Control Panel — {{ Auth::user()->name }}</h4>
            <p class="mb-0 text-white-50">Akses penuh seluruh konfigurasi sistem, manajemen pengguna (RBAC), master gudang, pengiriman, dan integrasi modul.</p>
        </div>
        <div class="badge bg-white text-danger px-3 py-2 fs-6">
            <i class="bi bi-person-fill-gear me-1"></i> Hak Akses Tertinggi (Super Admin)
        </div>
    </div>
</div>

<!-- Admin Action Bar -->
<div class="card stat-card bg-white p-3 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="fw-bold text-dark"><i class="bi bi-sliders text-danger me-1"></i> Tindakan Administrasi Sistem:</span>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('users.create') }}" class="btn btn-sm btn-danger">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna (User)
            </a>
            <a href="{{ route('shipments.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-printer-fill me-1"></i> Terbitkan Resi Baru
            </a>
            <a href="{{ route('items.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-box-seam me-1"></i> Tambah Master Barang
            </a>
            <a href="{{ route('warehouses.create') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-building-add me-1"></i> Tambah Gudang Baru
            </a>
        </div>
    </div>
</div>

<!-- Admin System Metrics -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Pengguna Terdaftar</div>
                    <h2 class="fw-bold text-dark mb-0 mt-1">{{ $totalUsers }} User</h2>
                    <small class="text-muted">Staff, Kurir, Manajer & Admin</small>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-circle fs-3">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Fasilitas Gudang</div>
                    <h2 class="fw-bold text-primary mb-0 mt-1">{{ $totalWarehouses }} Gudang</h2>
                    <small class="text-muted">Pusat & Hub Transit</small>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle fs-3">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Master Barang</div>
                    <h2 class="fw-bold text-success mb-0 mt-1">{{ $totalItems }} SKU</h2>
                    <small class="text-muted">Katalog Aktif</small>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle fs-3">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-white p-3 h-100 border-start border-4 border-info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Resi Pengiriman</div>
                    <h2 class="fw-bold text-info mb-0 mt-1">{{ $totalShipments }} Resi</h2>
                    <small class="text-muted">{{ $totalSuppliers }} Mitra Supplier</small>
                </div>
                <div class="bg-info-subtle text-info p-3 rounded-circle fs-3">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row: User Accounts Table & Recent Logistik -->
<div class="row g-3">
    <!-- User Management Table for Admin -->
    <div class="col-lg-7">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-person-lines-fill text-danger me-2"></i> Pengguna Sistem & Hak Akses (RBAC)</h6>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-link text-decoration-none">Kelola Semua Pengguna &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role / Peran</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentUsers as $u)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $u->name }}</td>
                                <td class="small">{{ $u->email }}</td>
                                <td>
                                    @if($u->role === 'admin')
                                        <span class="badge bg-danger">Administrator</span>
                                    @elseif($u->role === 'staff_gudang')
                                        <span class="badge bg-success">Staff Gudang</span>
                                    @elseif($u->role === 'kurir')
                                        <span class="badge bg-warning text-dark">Kurir</span>
                                    @elseif($u->role === 'manajer')
                                        <span class="badge bg-primary">Manajer</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-secondary py-0 px-2">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- System Fast Links & Recent Shipments -->
    <div class="col-lg-5">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-activity text-primary me-2"></i> Aktivitas Resi Terkini</h6>
                <a href="{{ route('shipments.index') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Resi &rarr;</a>
            </div>
            <div class="p-3">
                @foreach($recentShipments as $sh)
                    <div class="border rounded p-2 mb-2 d-flex justify-content-between align-items-center small">
                        <div>
                            <div class="fw-bold text-primary">{{ $sh->tracking_number }}</div>
                            <div class="text-muted">{{ $sh->sender_name }} &rarr; {{ $sh->receiver_name }}</div>
                        </div>
                        <span class="badge {{ $sh->current_status === 'Terkirim' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $sh->current_status }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
