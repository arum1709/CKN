@extends('layouts.app')

@section('title', 'Detail Gudang & Zonasi')
@section('page_title', 'Detail Gudang & Zonasi Rak')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('warehouses.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Gudang
        </a>
        <h4 class="fw-bold mb-0 text-dark">{{ $warehouse->name }} (<code>{{ $warehouse->code }}</code>)</h4>
    </div>
    <div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addZoneModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Zona / Rak Baru
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Warehouse Info Card -->
    <div class="col-md-4">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Informasi Fasilitas</h6>
            <div class="small">
                <div class="mb-2"><strong class="text-muted">Kota:</strong> <div>{{ $warehouse->city }}</div></div>
                <div class="mb-2"><strong class="text-muted">Alamat:</strong> <div>{{ $warehouse->address }}</div></div>
                <div class="mb-2"><strong class="text-muted">Kontak:</strong> <div>{{ $warehouse->phone ?? '-' }}</div></div>
                <div class="mb-2"><strong class="text-muted">Kepala Gudang:</strong> <div>{{ $warehouse->manager_name ?? '-' }}</div></div>
                <div class="mb-2"><strong class="text-muted">Total Kapasitas:</strong> <div>{{ number_format($warehouse->capacity_m3, 0) }} m³</div></div>
            </div>
        </div>
    </div>

    <!-- Zones List -->
    <div class="col-md-8">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-dark">Daftar Zonasi & Rak Penyimpanan</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Zona</th>
                            <th>Kode Rak</th>
                            <th>Kategori Disimpan</th>
                            <th>Jml Barang</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warehouse->zones as $z)
                            <tr>
                                <td class="fw-semibold">{{ $z->zone_name }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $z->rack_code }}</span></td>
                                <td class="text-muted">{{ $z->category_stored ?? '-' }}</td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $z->items->count() }} Item</span></td>
                                <td class="text-end">
                                    <form action="{{ route('warehouses.zones.destroy', $z) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus zona ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada zonasi/rak yang didaftarkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Zona -->
<div class="modal fade" id="addZoneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('warehouses.zones.store', $warehouse) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Zona / Rak</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Zona <span class="text-danger">*</span></label>
                        <input type="text" name="zone_name" class="form-control" placeholder="Contoh: Zona A - Barang Elektronik" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode Rak <span class="text-danger">*</span></label>
                        <input type="text" name="rack_code" class="form-control" placeholder="Contoh: RAK-A1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Barang Disimpan</label>
                        <input type="text" name="category_stored" class="form-control" placeholder="Contoh: Elektronik, Bahan Kemasan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keterangan / Posisi</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Dekat pintu loading dock utara..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Zona</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
