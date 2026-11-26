@extends('layouts.app')

@section('title', 'Buat Resi Pengiriman Baru')
@section('page_title', 'Penerbitan Surat Jalan & Resi Logistik')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card stat-card bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-0">Formulir Pengiriman Barang Baru</h5>
                    <small class="text-muted">Nomor Resi Resmi: <code class="fw-bold text-primary fs-6">{{ $generatedResi }}</code></small>
                </div>
                <a href="{{ route('shipments.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <form action="{{ route('shipments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="tracking_number" value="{{ $generatedResi }}">

                <!-- Shipment Service & Origin -->
                <div class="card bg-light border-0 p-3 mb-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Layanan Ekspedisi <span class="text-danger">*</span></label>
                            <select name="service_type" class="form-select" required>
                                <option value="Reguler">Reguler (2-3 Hari)</option>
                                <option value="Express (Next Day)">Express (Next Day / 1 Hari)</option>
                                <option value="Kargo (Berat)">Kargo (Berat / Peti)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Gudang Asal (Drop Point) <span class="text-danger">*</span></label>
                            <select name="warehouse_origin_id" class="form-select" required>
                                @foreach($warehouses as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }} ({{ $w->city }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Gudang Tujuan (Hub Transit)</label>
                            <select name="warehouse_dest_id" class="form-select">
                                <option value="">-- Langsung Diantar / Hub Terdekat --</option>
                                @foreach($warehouses as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }} ({{ $w->city }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Sender & Receiver Information -->
                <div class="row g-4 mb-4">
                    <!-- Pengirim -->
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-arrow-up-right-circle me-1"></i> Data Pengirim</h6>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Nama Pengirim <span class="text-danger">*</span></label>
                                <input type="text" name="sender_name" class="form-control" placeholder="Nama toko / perorangan" value="{{ old('sender_name') }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="sender_phone" class="form-control" placeholder="08..." value="{{ old('sender_phone') }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Kota Asal <span class="text-danger">*</span></label>
                                <input type="text" name="sender_city" class="form-control" placeholder="Medan" value="{{ old('sender_city', 'Medan') }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="sender_address" class="form-control" rows="2" placeholder="Jl..." required>{{ old('sender_address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Penerima -->
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <h6 class="fw-bold text-success mb-3"><i class="bi bi-geo-alt-fill me-1"></i> Data Penerima</h6>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Nama Penerima <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_name" class="form-control" placeholder="Nama penerima paket" value="{{ old('receiver_name') }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_phone" class="form-control" placeholder="08..." value="{{ old('receiver_phone') }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Kota / Wilayah Tujuan <span class="text-danger">*</span></label>
                                <input type="text" name="receiver_city" class="form-control" placeholder="Tebing Tinggi / Belawan / ..." value="{{ old('receiver_city') }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-semibold">Alamat Pengantaran Lengkap <span class="text-danger">*</span></label>
                                <textarea name="receiver_address" class="form-control" rows="2" placeholder="Jl. No..." required>{{ old('receiver_address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package Details & Pricing -->
                <div class="card border rounded-3 p-3 mb-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-box-seam me-1"></i> Rincian Paket Barang</h6>
                    
                    <div id="items-container">
                        <div class="row g-2 align-items-center mb-2 item-row">
                            <div class="col-md-6">
                                <input type="text" name="items[0][item_name]" class="form-control" placeholder="Deskripsi nama barang (misal: Monitor 24 Inch)" required>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="items[0][quantity]" class="form-control" placeholder="Jumlah" min="1" value="1" required>
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.1" name="items[0][weight]" class="form-control" placeholder="Berat (kg)" value="1.0" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-3 pt-3 border-top">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Total Berat Paket (Kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="total_weight" class="form-control" value="{{ old('total_weight', 1.0) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Ongkos Kirim (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="shipping_cost" class="form-control" value="{{ old('shipping_cost', 25000) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_status" class="form-select" required>
                                <option value="Lunas">Lunas</option>
                                <option value="COD">COD (Bayar di Tempat)</option>
                                <option value="Tagihan">Tagihan Korporat</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Tugaskan Kurir</label>
                            <select name="courier_id" class="form-select">
                                <option value="">-- Nanti Saja --</option>
                                @foreach($couriers as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Instruksi Khusus / Catatan Pengiriman</label>
                            <input type="text" name="notes" class="form-control" placeholder="Contoh: Paket pecah belah, hubungi penerima sebelum antar">
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-printer me-1"></i> Terbitkan Resi & Surat Jalan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
