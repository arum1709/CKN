@extends('layouts.app')

@section('title', 'Mutasi Stok')
@section('page_title', 'Riwayat Mutasi Stok Keluar / Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Log Mutasi Stok</h4>
        <small class="text-muted">Audit trail pergerakan stok masuk, keluar, dan penyesuaian opname fisik</small>
    </div>
</div>

<!-- Filter Box -->
<div class="card stat-card bg-white p-3 mb-4">
    <form action="{{ route('stock-movements.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari nama barang atau no. referensi..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">-- Semua Jenis Mutasi --</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Barang Masuk (Inbound)</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Barang Keluar (Outbound)</option>
                <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Opname Fisik (Adjustment)</option>
            </select>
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
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i></button>
        </div>
    </form>
</div>

<!-- Table -->
<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>No. Ref</th>
                    <th>Barang</th>
                    <th>Gudang</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-center">Awal &rarr; Akhir</th>
                    <th>Keterangan / Asal-Tujuan</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                    <tr>
                        <td class="small text-muted">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td><code>{{ $m->reference_no }}</code></td>
                        <td>
                            <a href="{{ route('items.show', $m->item_id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $m->item->name ?? '-' }}
                            </a>
                        </td>
                        <td class="small">{{ $m->warehouse->name ?? '-' }}</td>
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
                        <td class="text-center small">{{ $m->stock_before }} &rarr; <strong>{{ $m->stock_after }}</strong></td>
                        <td class="small">
                            <div>{{ $m->source_destination }}</div>
                            @if($m->notes) <small class="text-muted">{{ $m->notes }}</small> @endif
                        </td>
                        <td class="small text-muted">{{ $m->user->name ?? 'Sistem' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">Belum ada riwayat mutasi stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($movements->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $movements->links() }}
        </div>
    @endif
</div>
@endsection
