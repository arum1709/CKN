@extends('layouts.app')

@section('title', 'Detail PO: ' . $purchaseOrder->po_number)
@section('page_title', 'Detail Purchase Order')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar PO
        </a>
        <h4 class="fw-bold mb-0 text-dark">PO: {{ $purchaseOrder->po_number }}</h4>
        <span class="badge bg-primary">{{ $purchaseOrder->status }}</span>
    </div>
    <div>
        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalStatusPO">
            <i class="bi bi-arrow-repeat me-1"></i> Ubah Status PO
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold border-bottom pb-2 mb-3">Informasi Supplier</h6>
            <div class="small">
                <div class="mb-2"><strong class="text-muted">Nama:</strong> <span class="fw-bold">{{ $purchaseOrder->supplier->name }}</span></div>
                <div class="mb-2"><strong class="text-muted">PIC:</strong> {{ $purchaseOrder->supplier->contact_person }}</div>
                <div class="mb-2"><strong class="text-muted">Telepon:</strong> {{ $purchaseOrder->supplier->phone }}</div>
                <div class="mb-2"><strong class="text-muted">Alamat:</strong> {{ $purchaseOrder->supplier->address }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold border-bottom pb-2 mb-3">Informasi Pesanan & Gudang</h6>
            <div class="small">
                <div class="mb-2"><strong class="text-muted">Gudang Tujuan:</strong> <span class="fw-bold">{{ $purchaseOrder->warehouse->name }}</span></div>
                <div class="mb-2"><strong class="text-muted">Tanggal Pemesanan:</strong> {{ date('d F Y', strtotime($purchaseOrder->order_date)) }}</div>
                <div class="mb-2"><strong class="text-muted">Estimasi Tiba:</strong> {{ $purchaseOrder->expected_date ? date('d F Y', strtotime($purchaseOrder->expected_date)) : '-' }}</div>
                <div class="mb-2"><strong class="text-muted">Dibuat Oleh:</strong> {{ $purchaseOrder->creator->name ?? 'Admin' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Items Table -->
<div class="card stat-card bg-white">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">Rincian Barang yang Dipesan</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Jumlah Dipesan</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchaseOrder->items as $it)
                    <tr>
                        <td><code>{{ $it->item->sku }}</code></td>
                        <td class="fw-semibold">{{ $it->item->name }}</td>
                        <td class="text-center">{{ $it->quantity_ordered }} {{ $it->item->unit }}</td>
                        <td class="text-end">Rp {{ number_format($it->unit_price, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="4" class="text-end fs-6">TOTAL PESANAN:</th>
                    <th class="text-end fs-6 text-primary">Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Modal Status PO -->
<div class="modal fade" id="modalStatusPO" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('purchase-orders.update-status', $purchaseOrder) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Ubah Status Purchase Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label small fw-semibold">Pilih Status</label>
                    <select name="status" class="form-select">
                        <option value="Draft" {{ $purchaseOrder->status === 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Dipesan" {{ $purchaseOrder->status === 'Dipesan' ? 'selected' : '' }}>Dipesan</option>
                        <option value="Sebagian Diterima" {{ $purchaseOrder->status === 'Sebagian Diterima' ? 'selected' : '' }}>Sebagian Diterima</option>
                        <option value="Selesai" {{ $purchaseOrder->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ $purchaseOrder->status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Status</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
