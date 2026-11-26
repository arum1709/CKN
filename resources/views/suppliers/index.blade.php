@extends('layouts.app')

@section('title', 'Manajemen Supplier')
@section('page_title', 'Master Data Mitra Supplier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Mitra Supplier</h4>
        <small class="text-muted">Penyedia barang kebutuhan logistik, packaging, dan produk retail</small>
    </div>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Supplier Baru
    </a>
</div>

<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Supplier</th>
                    <th>Contact Person</th>
                    <th>No. Telepon & Email</th>
                    <th>Alamat</th>
                    <th class="text-center">Total PO</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $sup)
                    <tr>
                        <td><code>{{ $sup->code }}</code></td>
                        <td class="fw-bold text-dark">{{ $sup->name }}</td>
                        <td>{{ $sup->contact_person ?? '-' }}</td>
                        <td>
                            <div><i class="bi bi-telephone text-muted"></i> {{ $sup->phone }}</div>
                            @if($sup->email)
                                <div class="text-muted small"><i class="bi bi-envelope"></i> {{ $sup->email }}</div>
                            @endif
                        </td>
                        <td class="small">{{ $sup->address }}</td>
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary">{{ $sup->purchase_orders_count }} PO</span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $sup->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $sup->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('suppliers.edit', $sup) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
