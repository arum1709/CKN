@extends('layouts.app')

@section('title', 'Edit Barang: ' . $item->name)
@section('page_title', 'Ubah Data Master Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card stat-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Ubah Data Barang: {{ $item->name }}</h5>
                <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('items.update', $item) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode SKU <span class="text-danger">*</span></label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku', $item->sku) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode Barcode</label>
                        <input type="text" name="barcode" class="form-control" value="{{ old('barcode', $item->barcode) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="category" class="form-control" value="{{ old('category', $item->category) }}" required>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="unit" class="form-control" value="{{ old('unit', $item->unit) }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Berat (Kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="weight_kg" class="form-control" value="{{ old('weight_kg', $item->weight_kg) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Penempatan Gudang <span class="text-danger">*</span></label>
                        <select name="warehouse_id" class="form-select" required>
                            @foreach($warehouses as $w)
                                <option value="{{ $w->id }}" {{ $item->warehouse_id == $w->id ? 'selected' : '' }}>
                                    {{ $w->name }} ({{ $w->city }})
                                </option>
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
                                        <option value="{{ $z->id }}" {{ $item->zone_id == $z->id ? 'selected' : '' }}>
                                            {{ $z->zone_name }} ({{ $z->rack_code }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Batas Minimum Stok (Alert) <span class="text-danger">*</span></label>
                        <input type="number" name="minimum_stock" class="form-control" value="{{ old('minimum_stock', $item->minimum_stock) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="unit_price" class="form-control" value="{{ old('unit_price', $item->unit_price) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ $item->status === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ $item->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi / Catatan Penyimpanan</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $item->description) }}</textarea>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Perbarui Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
