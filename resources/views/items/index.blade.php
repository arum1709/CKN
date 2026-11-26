@extends('layouts.app')

@section('title', 'Master Stok Barang')
@section('page_title', 'Manajemen Stok & Inventaris Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Inventaris Stok Barang</h4>
        <small class="text-muted">Pencatatan real-time, monitoring stok minimum, dan mutasi barang</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('items.index', ['filter' => 'low_stock']) }}" class="btn btn-outline-danger">
            <i class="bi bi-bell-fill me-1"></i> Filter Stok Menipis
        </a>
        @if(in_array(Auth::user()->role, ['admin', 'staff_gudang']))
            <a href="{{ route('items.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang Baru
            </a>
        @endif
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card stat-card bg-white p-3 mb-4">
    <form action="{{ route('items.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari nama barang, SKU, atau barcode..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="warehouse_id" class="form-select">
                <option value="">-- Semua Gudang --</option>
                @foreach($warehouses as $wh)
                    <option value="{{ $wh->id }}" {{ request('warehouse_id') == $wh->id ? 'selected' : '' }}>
                        {{ $wh->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            @if(request()->anyFilled(['search', 'warehouse_id', 'category', 'filter']))
                <a href="{{ route('items.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Items Table -->
<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>SKU / Barcode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Gudang / Lokasi Rak</th>
                    <th class="text-center">Stok Minimum</th>
                    <th class="text-center">Stok Saat Ini</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="{{ $item->isLowStock() ? 'table-danger-subtle' : '' }}">
                        <td>
                            <code class="fw-bold text-dark">{{ $item->sku }}</code>
                            @if($item->barcode)
                                <div class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-upc"></i> {{ $item->barcode }}</div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('items.show', $item) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $item->name }}
                            </a>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $item->weight_kg }} kg / {{ $item->unit }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $item->category }}</span></td>
                        <td>
                            <div class="small fw-semibold">{{ $item->warehouse->name ?? '-' }}</div>
                            <small class="text-muted">{{ $item->zone->zone_name ?? 'Zona Bebas' }} ({{ $item->zone->rack_code ?? '-' }})</small>
                        </td>
                        <td class="text-center text-muted">{{ $item->minimum_stock }} {{ $item->unit }}</td>
                        <td class="text-center">
                            @if($item->isLowStock())
                                <span class="badge bg-danger px-2 py-1 fs-6">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $item->current_stock }} {{ $item->unit }}
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success px-2 py-1 fs-6 fw-bold">
                                    {{ $item->current_stock }} {{ $item->unit }}
                                </span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('items.show', $item) }}" class="btn btn-outline-primary" title="Detail & Mutasi">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(in_array(Auth::user()->role, ['admin', 'staff_gudang']))
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-secondary" title="Edit Barang">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data barang yang sesuai kriteria pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
