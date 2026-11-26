@extends('layouts.app')

@section('title', 'Edit Gudang')
@section('page_title', 'Ubah Data Gudang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card stat-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Ubah Data Gudang: {{ $warehouse->name }}</h5>
                <a href="{{ route('warehouses.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('warehouses.update', $warehouse) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kode Gudang <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $warehouse->code) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Gudang <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $warehouse->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kota / Wilayah <span class="text-danger">*</span></label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $warehouse->city) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kapasitas (m³) <span class="text-danger">*</span></label>
                        <input type="number" step="0.1" name="capacity_m3" class="form-control" value="{{ old('capacity_m3', $warehouse->capacity_m3) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" required>{{ old('address', $warehouse->address) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Kepala Gudang</label>
                        <input type="text" name="manager_name" class="form-control" value="{{ old('manager_name', $warehouse->manager_name) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">No. Telepon / Kontak</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $warehouse->phone) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ $warehouse->status === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ $warehouse->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Perbarui Gudang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
