@extends('layouts.app')

@section('title', 'Buat Purchase Order Baru')
@section('page_title', 'Formulir Pemesanan Barang ke Supplier')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card stat-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Penerbitan PO Baru</h5>
                <a href="{{ route('purchase-orders.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('purchase-orders.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Pilih Mitra Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->contact_person }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Gudang Penerima <span class="text-danger">*</span></label>
                        <select name="warehouse_id" class="form-select" required>
                            @foreach($warehouses as $w)
                                <option value="{{ $w->id }}">{{ $w->name }} ({{ $w->city }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Order <span class="text-danger">*</span></label>
                        <input type="date" name="order_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Perkiraan Tanggal Tiba</label>
                        <input type="date" name="expected_date" class="form-control" value="{{ date('Y-m-d', strtotime('+3 days')) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan Pemesanan</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Catatan syarat pengiriman / termin pembayaran..."></textarea>
                    </div>
                </div>

                <!-- PO Item List -->
                <div class="card border p-3 mb-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-cart-plus me-1"></i> Barang yang Dipesan</h6>
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilih Barang</label>
                            <select name="items[0][item_id]" class="form-select" required>
                                @foreach($items as $it)
                                    <option value="{{ $it->id }}">{{ $it->name }} (Stok saat ini: {{ $it->current_stock }} {{ $it->unit }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Jumlah Dipesan</label>
                            <input type="number" name="items[0][quantity_ordered]" class="form-control" placeholder="Qty" min="1" value="10" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Harga Satuan (Rp)</label>
                            <input type="number" name="items[0][unit_price]" class="form-control" placeholder="Harga Satuan" min="0" value="50000" required>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-save me-1"></i> Terbitkan Purchase Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
