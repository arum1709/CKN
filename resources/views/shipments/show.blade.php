@extends('layouts.app')

@section('title', 'Detail Resi: ' . $shipment->tracking_number)
@section('page_title', 'Detail Pengiriman & Timeline Pelacakan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('shipments.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengiriman
        </a>
        <h4 class="fw-bold mb-0 text-dark">
            Resi: <span class="text-primary">{{ $shipment->tracking_number }}</span>
        </h4>
        <span class="badge bg-light text-dark border">{{ $shipment->service_type }}</span>
        <span class="badge {{ $shipment->payment_status === 'Lunas' ? 'bg-success' : 'bg-warning text-dark' }}">
            {{ $shipment->payment_status }}
        </span>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('public.tracking', ['resi' => $shipment->tracking_number]) }}" target="_blank" class="btn btn-outline-info">
            <i class="bi bi-box-arrow-up-right me-1"></i> Link Publik Pelanggan
        </a>
        @if(in_array(Auth::user()->role, ['admin', 'staff_gudang']))
            <a href="{{ route('shipments.print', $shipment) }}" target="_blank" class="btn btn-dark">
                <i class="bi bi-printer me-1"></i> Cetak Surat Jalan
            </a>
        @endif
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUpdateStatus">
            <i class="bi bi-arrow-repeat me-1"></i> Update Status Logistik
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Current Status Highlight -->
    <div class="col-12">
        <div class="card stat-card bg-white p-3 border-start border-4 border-primary">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <small class="text-muted text-uppercase fw-semibold">Status Pengiriman Saat Ini</small>
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="bi bi-truck text-primary me-2"></i> {{ $shipment->current_status }}
                    </h4>
                </div>
                <div>
                    @if($shipment->delivered_at)
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> Diterima oleh: {{ $shipment->recipient_signature_name ?? 'Penerima' }} ({{ $shipment->delivered_at->format('d/m/Y H:i') }})
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sender & Receiver Details -->
    <div class="col-md-6">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2"><i class="bi bi-arrow-up-right-circle me-1"></i> Informasi Pengirim</h6>
            <div class="small">
                <div class="mb-2"><strong class="text-muted">Nama:</strong> <span class="fw-bold fs-6">{{ $shipment->sender_name }}</span></div>
                <div class="mb-2"><strong class="text-muted">No. Telp:</strong> {{ $shipment->sender_phone }}</div>
                <div class="mb-2"><strong class="text-muted">Kota:</strong> {{ $shipment->sender_city }}</div>
                <div class="mb-2"><strong class="text-muted">Alamat:</strong> {{ $shipment->sender_address }}</div>
                <div class="pt-2 border-top"><strong class="text-muted">Gudang Asal:</strong> {{ $shipment->originWarehouse->name }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card stat-card bg-white p-4 h-100">
            <h6 class="fw-bold text-success mb-3 border-bottom pb-2"><i class="bi bi-geo-alt-fill me-1"></i> Informasi Penerima</h6>
            <div class="small">
                <div class="mb-2"><strong class="text-muted">Nama:</strong> <span class="fw-bold fs-6">{{ $shipment->receiver_name }}</span></div>
                <div class="mb-2"><strong class="text-muted">No. Telp:</strong> {{ $shipment->receiver_phone }}</div>
                <div class="mb-2"><strong class="text-muted">Kota:</strong> {{ $shipment->receiver_city }}</div>
                <div class="mb-2"><strong class="text-muted">Alamat:</strong> {{ $shipment->receiver_address }}</div>
                <div class="pt-2 border-top">
                    <strong class="text-muted">Kurir Penanggung Jawab:</strong> 
                    <span class="fw-semibold text-dark">{{ $shipment->courier->name ?? 'Belum Ditugaskan' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tracking Timeline and Items Row -->
<div class="row g-3">
    <!-- Timeline Logs -->
    <div class="col-lg-7">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-primary me-2"></i> Log Pergerakan & Tracking Paket</h6>
            </div>
            <div class="card-body p-4">
                <div class="timeline ps-2">
                    @forelse($shipment->logs->reverse() as $index => $log)
                        <div class="timeline-item {{ $index === 0 ? 'active' : '' }}" style="position: relative; padding-left: 32px; padding-bottom: 20px; border-left: 2px solid #e2e8f0; margin-left: 8px;">
                            <div style="position: absolute; left: -9px; top: 0; width: 16px; height: 16px; border-radius: 50%; background: {{ $index === 0 ? '#2563eb' : '#94a3b8' }};"></div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge {{ $index === 0 ? 'bg-primary' : 'bg-secondary' }}">{{ $log->status }}</span>
                                <small class="text-muted">{{ $log->created_at->format('d M Y, H:i') }} WIB</small>
                            </div>
                            <div class="fw-semibold text-dark">{{ $log->location }}</div>
                            <p class="text-muted small mb-0">{{ $log->description }}</p>
                            @if($log->recordedBy)
                                <small class="text-muted" style="font-size: 0.72rem;">Dicatat oleh: {{ $log->recordedBy->name }}</small>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small">Belum ada riwayat pergerakan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Items List & Financial Info -->
    <div class="col-lg-5">
        <div class="card stat-card bg-white h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-box-seam me-2"></i> Rincian Paket Barang</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Berat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shipment->items as $it)
                            <tr>
                                <td class="fw-semibold">{{ $it->item_name }}</td>
                                <td class="text-center">{{ $it->quantity }}</td>
                                <td class="text-end">{{ $it->weight }} kg</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light p-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Total Berat:</span>
                    <span class="fw-bold">{{ $shipment->total_weight }} kg</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Biaya Kirim ({{ $shipment->payment_status }}):</span>
                    <span class="fw-bold fs-6 text-primary">Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Status -->
<div class="modal fade" id="modalUpdateStatus" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('shipments.update-status', $shipment) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Update Status Logistik Paket</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih Status Baru <span class="text-danger">*</span></label>
                        <select name="status" id="status_select" class="form-select" required onchange="toggleDeliveredFields(this.value)">
                            <option value="Diterima di Gudang Asal">Diterima di Gudang Asal</option>
                            <option value="Dalam Perjalanan Antar Gudang">Dalam Perjalanan Antar Gudang</option>
                            <option value="Tiba di Gudang Tujuan">Tiba di Gudang Tujuan</option>
                            <option value="Sedang Diantar Kurir">Sedang Diantar Kurir</option>
                            <option value="Terkirim">Terkirim (Sukses Sampai)</option>
                            <option value="Gagal / Retur">Gagal / Retur</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Lokasi Saat Ini <span class="text-danger">*</span></label>
                        <input type="text" name="location" class="form-control" placeholder="Contoh: Hub Transit Tebing Tinggi / Alamat Penerima" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi / Keterangan Kejadian <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Paket sedang dimuat ke armada truk untuk keberangkatan..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kurir yang Menangani</label>
                        <select name="courier_id" class="form-select">
                            <option value="">-- Tetap / Tidak Diubah --</option>
                            @foreach($couriers as $c)
                                <option value="{{ $c->id }}" {{ $shipment->courier_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="delivered_fields" style="display: none;" class="p-3 bg-light rounded border mb-3">
                        <label class="form-label small fw-semibold">Nama Penerima Paket (Yang Tanda Tangan)</label>
                        <input type="text" name="recipient_signature_name" class="form-control" placeholder="Contoh: Budi (Penerima Langsung) / Pak Joko (Security)">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Status Baru</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleDeliveredFields(val) {
        document.getElementById('delivered_fields').style.display = (val === 'Terkirim') ? 'block' : 'none';
    }
</script>
@endsection
