@extends('layouts.app')

@section('title', 'Laporan Operasional')
@section('page_title', 'Pusat Laporan & Rekapitulasi Data')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Laporan & Rekapitulasi Operasional</h4>
        <small class="text-muted">Filter laporan stok fisik, mutasi masuk/keluar, dan rekap pengiriman ekspedisi</small>
    </div>
    @if(request()->anyFilled(['type']))
        <a href="{{ route('reports.print', request()->all()) }}" target="_blank" class="btn btn-dark">
            <i class="bi bi-printer me-1"></i> Cetak Laporan (Print / PDF)
        </a>
    @endif
</div>

<!-- Report Navigation Tabs -->
<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item">
        <a class="nav-link {{ $reportType === 'stock' ? 'active' : 'bg-white' }}" href="{{ route('reports.index', ['type' => 'stock']) }}">
            <i class="bi bi-boxes me-1"></i> Laporan Stok Barang
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $reportType === 'movements' ? 'active' : 'bg-white' }}" href="{{ route('reports.index', ['type' => 'movements']) }}">
            <i class="bi bi-arrow-left-right me-1"></i> Laporan Mutasi Keluar/Masuk
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $reportType === 'shipments' ? 'active' : 'bg-white' }}" href="{{ route('reports.index', ['type' => 'shipments']) }}">
            <i class="bi bi-truck me-1"></i> Laporan Pengiriman Logistik
        </a>
    </li>
</ul>

<!-- Filter Bar -->
<div class="card stat-card bg-white p-3 mb-4">
    <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="type" value="{{ $reportType }}">
        <div class="col-md-5">
            <select name="warehouse_id" class="form-select">
                <option value="">-- Semua Gudang --</option>
                @foreach($warehouses as $wh)
                    <option value="{{ $wh->id }}" {{ request('warehouse_id') == $wh->id ? 'selected' : '' }}>
                        {{ $wh->name }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($reportType === 'movements')
            <div class="col-md-5">
                <select name="movement_type" class="form-select">
                    <option value="">-- Semua Jenis Mutasi --</option>
                    <option value="in" {{ request('movement_type') === 'in' ? 'selected' : '' }}>Barang Masuk (Inbound)</option>
                    <option value="out" {{ request('movement_type') === 'out' ? 'selected' : '' }}>Barang Keluar (Outbound)</option>
                    <option value="adjustment" {{ request('movement_type') === 'adjustment' ? 'selected' : '' }}>Opname Fisik</option>
                </select>
            </div>
        @elseif($reportType === 'shipments')
            <div class="col-md-5">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status Kiriman --</option>
                    <option value="Terkirim" {{ request('status') === 'Terkirim' ? 'selected' : '' }}>Terkirim</option>
                    <option value="Sedang Diantar Kurir" {{ request('status') === 'Sedang Diantar Kurir' ? 'selected' : '' }}>Sedang Diantar Kurir</option>
                    <option value="Diterima di Gudang Asal" {{ request('status') === 'Diterima di Gudang Asal' ? 'selected' : '' }}>Diterima di Gudang Asal</option>
                </select>
            </div>
        @else
            <div class="col-md-5">
                <input type="text" class="form-control" placeholder="Laporan Stok Menyeluruh" disabled>
            </div>
        @endif

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Tampilkan</button>
        </div>
    </form>
</div>

<!-- Report Content Table -->
<div class="card stat-card bg-white">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            @if($reportType === 'stock') Rekapitulasi Posisi Stok Gudang
            @elseif($reportType === 'movements') Rekapitulasi Mutasi Stok Inbound / Outbound
            @else Rekapitulasi Resi Pengiriman Barang
            @endif
        </h6>
        <a href="{{ route('reports.print', request()->all()) }}" target="_blank" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-printer me-1"></i> Print Laporan
        </a>
    </div>

    <div class="table-responsive">
        @if($reportType === 'stock' && $stockData)
            <table class="table table-hover table-custom mb-0">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Gudang / Rak</th>
                        <th class="text-center">Stok Min</th>
                        <th class="text-center">Stok Saat Ini</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalAsset = 0; @endphp
                    @foreach($stockData as $s)
                        @php $sub = $s->current_stock * $s->unit_price; $totalAsset += $sub; @endphp
                        <tr>
                            <td><code>{{ $s->sku }}</code></td>
                            <td class="fw-semibold">{{ $s->name }}</td>
                            <td>{{ $s->category }}</td>
                            <td>{{ $s->warehouse->name }}</td>
                            <td class="text-center">{{ $s->minimum_stock }} {{ $s->unit }}</td>
                            <td class="text-center fw-bold {{ $s->isLowStock() ? 'text-danger' : 'text-success' }}">
                                {{ $s->current_stock }} {{ $s->unit }}
                            </td>
                            <td class="text-end">Rp {{ number_format($s->unit_price, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="7" class="text-end fs-6">TOTAL NILAI ASET INVENTARIS:</th>
                        <th class="text-end fs-6 text-primary">Rp {{ number_format($totalAsset, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        @elseif($reportType === 'movements' && $movementData)
            <table class="table table-hover table-custom mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>No. Ref</th>
                        <th>Barang</th>
                        <th>Gudang</th>
                        <th class="text-center">Jenis</th>
                        <th class="text-center">Jumlah</th>
                        <th>Asal / Tujuan</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movementData as $m)
                        <tr>
                            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td><code>{{ $m->reference_no }}</code></td>
                            <td class="fw-semibold">{{ $m->item->name ?? '-' }}</td>
                            <td>{{ $m->warehouse->name ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $m->type === 'in' ? 'bg-success' : ($m->type === 'out' ? 'bg-danger' : 'bg-secondary') }}">
                                    {{ strtoupper($m->type) }}
                                </span>
                            </td>
                            <td class="text-center fw-bold">{{ $m->quantity }}</td>
                            <td>{{ $m->source_destination }}</td>
                            <td>{{ $m->user->name ?? 'Sistem' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($reportType === 'shipments' && $shipmentData)
            <table class="table table-hover table-custom mb-0">
                <thead>
                    <tr>
                        <th>No. Resi</th>
                        <th>Tgl Kirim</th>
                        <th>Pengirim</th>
                        <th>Penerima & Kota</th>
                        <th class="text-center">Berat</th>
                        <th class="text-end">Ongkir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalOngkir = 0; @endphp
                    @foreach($shipmentData as $sh)
                        @php $totalOngkir += $sh->shipping_cost; @endphp
                        <tr>
                            <td><code>{{ $sh->tracking_number }}</code></td>
                            <td>{{ $sh->created_at->format('d/m/Y') }}</td>
                            <td>{{ $sh->sender_name }}</td>
                            <td>{{ $sh->receiver_name }} ({{ $sh->receiver_city }})</td>
                            <td class="text-center">{{ $sh->total_weight }} kg</td>
                            <td class="text-end">Rp {{ number_format($sh->shipping_cost, 0, ',', '.') }}</td>
                            <td><span class="badge bg-secondary">{{ $sh->current_status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="5" class="text-end fs-6">TOTAL PENDAPATAN ONGKOS KIRIM:</th>
                        <th class="text-end fs-6 text-success">Rp {{ number_format($totalOngkir, 0, ',', '.') }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        @endif
    </div>
</div>
@endsection
