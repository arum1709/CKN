@extends('layouts.app')

@section('title', 'Tambah Gudang')
@section('page_title', 'Tambah Lokasi Gudang Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card stat-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Formulir Tambah Gudang</h5>
                <a href="{{ route('warehouses.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('warehouses.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kode Gudang <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: GDG-MDN-04" value="{{ old('code') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Gudang <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Gudang Transit Binjai" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kota / Wilayah <span class="text-danger">*</span></label>
                        <input type="text" name="city" class="form-control" placeholder="Contoh: Binjai" value="{{ old('city') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kapasitas (m³) <span class="text-danger">*</span></label>
                        <input type="number" step="0.1" name="capacity_m3" class="form-control" placeholder="500" value="{{ old('capacity_m3', 500) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Jl. Raya Binjai Km. 12..." required>{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Kepala Gudang</label>
                        <input type="text" name="manager_name" class="form-control" placeholder="Nama Person in Charge" value="{{ old('manager_name') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">No. Telepon / Kontak</label>
                        <input type="text" name="phone" class="form-control" placeholder="061-..." value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Gudang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
