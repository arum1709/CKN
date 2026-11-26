@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('page_title', 'Pendaftaran Mitra Supplier Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card stat-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Formulir Tambah Supplier</h5>
                <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: SUP-004" value="{{ old('code') }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama Perusahaan Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="PT / CV..." value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control" placeholder="Nama PIC" value="{{ old('contact_person') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="08..." value="{{ old('phone') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="supplier@email.com" value="{{ old('email') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Kantor / Pabrik <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Jl..." required>{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
