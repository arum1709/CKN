<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan - {{ $shipment->tracking_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #222;
            padding: 24px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .company-title {
            font-size: 18px;
            font-weight: bold;
        }
        .doc-title {
            text-align: right;
        }
        .doc-title h2 {
            margin: 0;
            font-size: 16px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .table th, .table td {
            border: 1px solid #999;
            padding: 6px 10px;
        }
        .table th {
            background-color: #f2f2f2;
        }
        .info-grid {
            display: flex;
            gap: 20px;
            margin-bottom: 16px;
        }
        .info-col {
            flex: 1;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
        }
        .signature-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            text-align: center;
        }
        .signature-box {
            width: 28%;
            border-top: 1px solid #333;
            padding-top: 6px;
            font-size: 12px;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; background: #e0f2fe; padding: 12px; border-radius: 6px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 18px; background: #0284c7; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Cetak Surat Jalan (Print)
        </button>
    </div>

    <div class="header">
        <div>
            <div class="company-title">CV CEPAT KIRIM NUSANTARA</div>
            <div>Jasa Ekspedisi & Manajemen Pergudangan Logistik</div>
            <div style="font-size: 11px; color: #555;">Jl. Gatot Subroto No. 120, Medan, Sumatera Utara | Telp: 061-8451234</div>
        </div>
        <div class="doc-title">
            <h2>SURAT JALAN / RESI RESMI</h2>
            <div style="font-size: 14px; font-weight: bold; margin-top: 4px;">{{ $shipment->tracking_number }}</div>
            <div style="font-size: 11px; color: #555;">Tgl: {{ $shipment->created_at->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-col">
            <strong style="text-decoration: underline;">DATA PENGIRIM:</strong>
            <div style="font-weight: bold; margin-top: 4px;">{{ $shipment->sender_name }}</div>
            <div>Telp: {{ $shipment->sender_phone }}</div>
            <div>Kota: {{ $shipment->sender_city }}</div>
            <div>Alamat: {{ $shipment->sender_address }}</div>
            <div style="margin-top: 6px; font-size: 11px; color: #555;">Gudang Asal: {{ $shipment->originWarehouse->name }}</div>
        </div>
        <div class="info-col">
            <strong style="text-decoration: underline;">DATA PENERIMA:</strong>
            <div style="font-weight: bold; margin-top: 4px;">{{ $shipment->receiver_name }}</div>
            <div>Telp: {{ $shipment->receiver_phone }}</div>
            <div>Kota: {{ $shipment->receiver_city }}</div>
            <div>Alamat: {{ $shipment->receiver_address }}</div>
            <div style="margin-top: 6px; font-size: 11px; color: #555;">Kurir: {{ $shipment->courier->name ?? 'Armada Ekspedisi' }}</div>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Rincian Barang / Paket</th>
                <th width="80" style="text-align: center;">Jumlah</th>
                <th width="100" style="text-align: right;">Berat (Kg)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shipment->items as $idx => $it)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td><strong>{{ $it->item_name }}</strong></td>
                    <td style="text-align: center;">{{ $it->quantity }}</td>
                    <td style="text-align: right;">{{ $it->weight }} kg</td>
                    <td>{{ $it->notes ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="text-align: right;">TOTAL:</th>
                <th style="text-align: right;">{{ $shipment->total_weight }} kg</th>
                <th>Biaya Kirim: Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }} ({{ $shipment->payment_status }})</th>
            </tr>
        </tfoot>
    </table>

    <div style="font-size: 11px; color: #444; margin-bottom: 24px;">
        <strong>Catatan Pengiriman:</strong> {{ $shipment->notes ?? 'Harap paket diperiksa saat diterima. Tanda tangani surat jalan ini sebagai bukti serah terima sah.' }}
    </div>

    <div class="signature-grid">
        <div class="signature-box">
            Pengirim
            <div style="margin-top: 55px;">( {{ $shipment->sender_name }} )</div>
        </div>
        <div class="signature-box">
            Petugas Gudang / Kurir
            <div style="margin-top: 55px;">( {{ $shipment->courier->name ?? 'Staff CKN' }} )</div>
        </div>
        <div class="signature-box">
            Penerima Barang
            <div style="margin-top: 55px;">( {{ $shipment->recipient_signature_name ?? '....................................' }} )</div>
        </div>
    </div>

</body>
</html>
