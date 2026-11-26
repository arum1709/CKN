<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - CV Cepat Kirim Nusantara</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 20px; line-height: 1.4; }
        .header { border-bottom: 2px solid #222; padding-bottom: 10px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; }
        .title { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 11px; }
        th, td { border: 1px solid #aaa; padding: 5px 8px; }
        th { background: #f0f0f0; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 16px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0284c7; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Cetak Dokumen
        </button>
    </div>

    <div class="header">
        <div>
            <div class="title">CV CEPAT KIRIM NUSANTARA</div>
            <div>Laporan Sistem Informasi Manajemen Gudang & Logistik</div>
            <div style="font-size: 10px; color: #555;">Dicetak pada: {{ date('d F Y, H:i') }} WIB</div>
        </div>
        <div style="text-align: right;">
            <div style="font-weight: bold; font-size: 13px;">
                @if($reportType === 'stock') REKAPITULASI STOK INVENTARIS GUDANG
                @elseif($reportType === 'movements') REKAPITULASI MUTASI MASUK & KELUAR
                @else REKAPITULASI PENGIRIMAN LOGISTIK
                @endif
            </div>
            <div style="font-size: 11px; color: #666;">Filter Gudang: {{ $warehouse ? $warehouse->name : 'Semua Lokasi' }}</div>
        </div>
    </div>

    @if($reportType === 'stock' && $items)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Gudang</th>
                    <th style="text-align: center;">Stok</th>
                    <th style="text-align: right;">Harga Satuan</th>
                    <th style="text-align: right;">Total Nilai</th>
                </tr>
            </thead>
            <tbody>
                @php $tot = 0; @endphp
                @foreach($items as $idx => $it)
                    @php $sub = $it->current_stock * $it->unit_price; $tot += $sub; @endphp
                    <tr>
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td>{{ $it->sku }}</td>
                        <td>{{ $it->name }}</td>
                        <td>{{ $it->category }}</td>
                        <td>{{ $it->warehouse->name }}</td>
                        <td style="text-align: center;">{{ $it->current_stock }} {{ $it->unit }}</td>
                        <td style="text-align: right;">Rp {{ number_format($it->unit_price, 0, ',', '.') }}</td>
                        <td style="text-align: right;">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="7" style="text-align: right;">TOTAL NILAI ASET:</th>
                    <th style="text-align: right;">Rp {{ number_format($tot, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    @elseif($reportType === 'movements' && $movements)
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>No. Referensi</th>
                    <th>Barang</th>
                    <th>Gudang</th>
                    <th style="text-align: center;">Jenis</th>
                    <th style="text-align: center;">Jumlah</th>
                    <th>Keterangan</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movements as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $m->reference_no }}</td>
                        <td>{{ $m->item->name ?? '-' }}</td>
                        <td>{{ $m->warehouse->name ?? '-' }}</td>
                        <td style="text-align: center;">{{ strtoupper($m->type) }}</td>
                        <td style="text-align: center;">{{ $m->quantity }}</td>
                        <td>{{ $m->source_destination }}</td>
                        <td>{{ $m->user->name ?? 'Sistem' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'shipments' && $shipments)
        <table>
            <thead>
                <tr>
                    <th>No. Resi</th>
                    <th>Tgl</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Kota Tujuan</th>
                    <th style="text-align: center;">Berat</th>
                    <th style="text-align: right;">Ongkir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php $totOngkir = 0; @endphp
                @foreach($shipments as $sh)
                    @php $totOngkir += $sh->shipping_cost; @endphp
                    <tr>
                        <td>{{ $sh->tracking_number }}</td>
                        <td>{{ $sh->created_at->format('d/m/Y') }}</td>
                        <td>{{ $sh->sender_name }}</td>
                        <td>{{ $sh->receiver_name }}</td>
                        <td>{{ $sh->receiver_city }}</td>
                        <td style="text-align: center;">{{ $sh->total_weight }} kg</td>
                        <td style="text-align: right;">Rp {{ number_format($sh->shipping_cost, 0, ',', '.') }}</td>
                        <td>{{ $sh->current_status }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" style="text-align: right;">TOTAL ONGKOS KIRIM:</th>
                    <th style="text-align: right;">Rp {{ number_format($totOngkir, 0, ',', '.') }}</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    @endif

    <div style="margin-top: 40px; display: flex; justify-content: flex-end;">
        <div style="text-align: center; width: 220px;">
            <div>Medan, {{ date('d F Y') }}</div>
            <div style="margin-top: 5px;">Mengetahui,</div>
            <div style="font-size: 10px; color: #444;">Manajer Proyek / Manajer Operasional</div>
            <div style="margin-top: 50px; font-weight: bold; text-decoration: underline;">Andreas Sihite</div>
            <div style="font-size: 10px; color: #555;">Project Manager — CV Cepat Kirim Nusantara</div>
        </div>
    </div>

</body>
</html>
