<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Resi Pengiriman - CV Cepat Kirim Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .hero-banner {
            background: linear-gradient(135deg, #1b2a47 0%, #1e3a5f 100%);
            color: white;
            padding: 60px 0 50px 0;
        }
        .tracking-box {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 30px;
            margin-top: -35px;
        }
        .timeline-item {
            position: relative;
            padding-left: 36px;
            padding-bottom: 24px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 24px;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }
        .timeline-item:last-child::before {
            display: none;
        }
        .timeline-dot {
            position: absolute;
            left: 0;
            top: 4px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #64748b;
        }
        .timeline-item.active .timeline-dot {
            background: #2563eb;
            color: white;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.2);
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: #1b2a47;">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('public.tracking') }}">
                <i class="bi bi-box-seam-fill text-warning fs-4"></i>
                <div>CV Cepat Kirim Nusantara</div>
            </a>
            <div class="ms-auto">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-grid me-1"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-lock me-1"></i> Login Staff
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-banner text-center">
        <div class="container">
            <h2 class="fw-bold mb-2">Lacak Pengiriman Paket Anda</h2>
            <p class="text-white-50 mb-0">Pantau pergerakan kargo dan paket Anda secara langsung dari gudang hingga ke tangan penerima</p>
        </div>
    </div>

    <!-- Tracking Input Box -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tracking-box">
                    <form action="{{ route('public.tracking') }}" method="GET">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-upc-scan text-primary"></i></span>
                            <input type="text" name="resi" class="form-control border-start-0" placeholder="Masukkan Nomor Resi (Contoh: CKN-20250115-001)" value="{{ $trackingNumber ?? '' }}" required>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-search me-1"></i> Lacak Resi
                            </button>
                        </div>
                    </form>

                    <!-- Quick Sample Resi -->
                    <div class="mt-3 text-muted small d-flex align-items-center gap-2 flex-wrap">
                        <span>Contoh resi untuk uji coba:</span>
                        <a href="{{ route('public.tracking', ['resi' => 'CKN-20250115-001']) }}" class="badge bg-light text-primary text-decoration-none border">CKN-20250115-001 (Sedang Diantar)</a>
                        <a href="{{ route('public.tracking', ['resi' => 'CKN-20250114-089']) }}" class="badge bg-light text-success text-decoration-none border">CKN-20250114-089 (Terkirim)</a>
                        <a href="{{ route('public.tracking', ['resi' => 'CKN-20250115-002']) }}" class="badge bg-light text-info text-decoration-none border">CKN-20250115-002 (Gudang Asal)</a>
                    </div>
                </div>

                @if($error)
                    <div class="alert alert-danger mt-4 d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <div>{{ $error }}</div>
                    </div>
                @endif

                @if($shipment)
                    <div class="card mt-4 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-primary text-white py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <small class="text-white-50 text-uppercase letter-spacing">Nomor Resi</small>
                                <h4 class="mb-0 fw-bold">{{ $shipment->tracking_number }}</h4>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-light text-dark px-3 py-2 fs-6">{{ $shipment->service_type }}</span>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <!-- Status Highlight -->
                            <div class="p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #eef2ff;">
                                <div>
                                    <div class="text-muted small">Status Terkini:</div>
                                    <h5 class="fw-bold text-primary mb-0">
                                        <i class="bi bi-clock-history me-1"></i> {{ $shipment->current_status }}
                                    </h5>
                                </div>
                                @if($shipment->current_status === 'Terkirim')
                                    <span class="badge bg-success px-3 py-2 fs-6">
                                        <i class="bi bi-check-circle me-1"></i> Paket Sukses Terkirim
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2 fs-6">
                                        <i class="bi bi-truck me-1"></i> Paket Dalam Proses
                                    </span>
                                @endif
                            </div>

                            <!-- Sender & Receiver Summary -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="text-muted small fw-semibold text-uppercase mb-2"><i class="bi bi-arrow-up-right-circle text-primary me-1"></i> Pengirim</div>
                                        <h6 class="fw-bold mb-1">{{ $shipment->sender_name }}</h6>
                                        <div class="small text-muted">{{ $shipment->sender_phone }}</div>
                                        <div class="small mt-1">{{ $shipment->sender_address }}, {{ $shipment->sender_city }}</div>
                                        <div class="small text-muted mt-2"><strong>Gudang Asal:</strong> {{ $shipment->originWarehouse->name }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="text-muted small fw-semibold text-uppercase mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Penerima</div>
                                        <h6 class="fw-bold mb-1">{{ $shipment->receiver_name }}</h6>
                                        <div class="small text-muted">{{ $shipment->receiver_phone }}</div>
                                        <div class="small mt-1">{{ $shipment->receiver_address }}, {{ $shipment->receiver_city }}</div>
                                        @if($shipment->courier)
                                            <div class="small text-muted mt-2"><strong>Kurir Bertugas:</strong> {{ $shipment->courier->name }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Shipment Items -->
                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">Rincian Paket:</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nama Barang / Isi Paket</th>
                                                <th class="text-center" width="100">Jumlah</th>
                                                <th class="text-end" width="120">Berat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($shipment->items as $it)
                                                <tr>
                                                    <td>{{ $it->item_name }}</td>
                                                    <td class="text-center">{{ $it->quantity }}</td>
                                                    <td class="text-end">{{ $it->weight }} kg</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Tracking Timeline -->
                            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i> Riwayat Perjalanan Paket:</h6>
                            <div class="timeline ps-2">
                                @forelse($shipment->logs->reverse() as $index => $log)
                                    <div class="timeline-item {{ $index === 0 ? 'active' : '' }}">
                                        <div class="timeline-dot">
                                            <i class="bi bi-check2"></i>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap">
                                            <span class="badge {{ $index === 0 ? 'bg-primary' : 'bg-secondary' }}">{{ $log->status }}</span>
                                            <small class="text-muted">{{ $log->created_at->format('d M Y, H:i') }} WIB</small>
                                        </div>
                                        <div class="fw-semibold text-dark">{{ $log->location }}</div>
                                        <p class="text-muted small mb-0">{{ $log->description }}</p>
                                    </div>
                                @empty
                                    <p class="text-muted small">Belum ada riwayat pergerakan yang dicatat.</p>
                                @endforelse
                            </div>

                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <footer class="py-4 text-center text-muted small border-top bg-white">
        &copy; 2025 CV Cepat Kirim Nusantara — Sistem Informasi Manajemen Gudang & Logistik
    </footer>

</body>
</html>
