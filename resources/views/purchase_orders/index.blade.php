@extends('layouts.app')

@section('title', 'Purchase Orders (PO)')
@section('page_title', 'Purchase Order (PO) Pengadaan Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Purchase Order (PO)</h4>
        <small class="text-muted">Pemesanan pengadaan stok barang dan perlengkapan logistik ke supplier</small>
    </div>
    <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Buat Purchase Order Baru
    </a>
</div>

<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>No. PO</th>
                    <th>Supplier</th>
                    <th>Gudang Tujuan</th>
                    <th>Tgl Pesan</th>
                    <th>Estimasi Tiba</th>
                    <th class="text-end">Total Nilai</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseOrders as $po)
                    <tr>
                        <td>
                            <a href="{{ route('purchase-orders.show', $po) }}" class="fw-bold text-primary text-decoration-none">
                                {{ $po->po_number }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $po->supplier->name }}</div>
                            <small class="text-muted">{{ $po->supplier->contact_person }}</small>
                        </td>
                        <td>{{ $po->warehouse->name }}</td>
                        <td>{{ date('d/m/Y', strtotime($po->order_date)) }}</td>
                        <td>{{ $po->expected_date ? date('d/m/Y', strtotime($po->expected_date)) : '-' }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($po->status === 'Selesai')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($po->status === 'Dipesan')
                                <span class="badge bg-primary">Dipesan</span>
                            @elseif($po->status === 'Sebagian Diterima')
                                <span class="badge bg-warning text-dark">Sebagian Diterima</span>
                            @else
                                <span class="badge bg-secondary">{{ $po->status }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('purchase-orders.show', $po) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada Purchase Order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
