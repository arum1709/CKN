@extends('layouts.app')

@section('title', 'Tambah Barang Baru')
@section('page_title', 'Pendaftaran Barang Baru ke Gudang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card stat-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Formulir Tambah Master Barang</h5>
                <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('items.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode SKU <span class="text-danger">*</span></label>
                        <input type="text" name="sku" class="form-control" placeholder="Contoh: BRG-ELK-003" value="{{ old('sku') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode Barcode</label>
                        <input type="text" name="barcode" class="form-control" placeholder="899..." value="{{ old('barcode') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Packaging">Packaging</option>
                            <option value="FMCG">FMCG / Sembako</option>
                            <option value="Pakaian / Tekstil">Pakaian / Tekstil</option>
                            <option value="Sparepart">Sparepart Kendaraan</option>
                            <option value="Dokumen">Dokumen Penting</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama lengkap barang..." value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="unit" class="form-control" placeholder="Pcs / Unit" value="{{ old('unit', 'Pcs') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Berat (Kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="weight_kg" class="form-control" value="{{ old('weight_kg', 1.0) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Penempatan Gudang <span class="text-danger">*</span></label>
                        <select name="warehouse_id" id="warehouse_select" class="form-select" required>
                            <option value="">-- Pilih Gudang --</option>
                            @foreach($warehouses as $w)
                                <option value="{{ $w->id }}">{{ $w->name }} ({{ $w->city }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Zonasi / Rak (Opsional)</label>
                        <select name="zone_id" class="form-select">
                            <option value="">-- Tanpa Zonasi Spesifik --</option>
                            @foreach($warehouses as $w)
                                <optgroup label="{{ $w->name }}">
                                    @foreach($w->zones as $z)
                                        <option value="{{ $z->id }}">{{ $z->zone_name }} ({{ $z->rack_code }})</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Stok Awal Saat Input <span class="text-danger">*</span></label>
                        <input type="number" name="current_stock" class="form-control" value="{{ old('current_stock', 0) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Batas Minimum Stok (Alert) <span class="text-danger">*</span></label>
                        <input type="number" name="minimum_stock" class="form-control" value="{{ old('minimum_stock', 10) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Harga Satuan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="unit_price" class="form-control" value="{{ old('unit_price', 0) }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi / Catatan Penyimpanan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Catatan perlakuan khusus..."></textarea>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
