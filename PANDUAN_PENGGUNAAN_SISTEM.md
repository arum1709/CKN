# PANDUAN ALUR PENGGUNAAN SISTEM (USER MANUAL & SOP)
## Sistem Informasi Manajemen Gudang & Logistik
### CV Cepat Kirim Nusantara

Dokumen ini menjelaskan alur operasional dan tata cara penggunaan setiap fitur sistem berdasarkan:
1. **Peran Pengguna (Role-Based Workflow):** Admin, Staff Gudang, Kurir, Manajer, dan Publik/Pelanggan.
2. **SOP Operasional Penutupan Setiap Sore (End of Day / Closing Routine):** Prosedur serah terima dan rekapitulasi harian sebelum gudang tutup.

---

## BAGIAN 1: PANDUAN PENGGUNAAN BERDASARKAN ROLE (PERAN)

```
┌────────────────────────────────────────────────────────────────────────┐
│                        ALUR BESAR SISTEM                              │
│                                                                        │
│   [Supplier] ──> (Staff Gudang: Inbound) ──> [Rak Gudang]             │
│                                                   │                    │
│   [Customer] <── (Kurir: Antar & Selesai) <── (Pengiriman / Resi)     │
│                                                                        │
│   [Manajer / Admin] : Monitoring Dashboard KPI, PO, & Laporan Cetak    │
└────────────────────────────────────────────────────────────────────────┘
```

---

### 1. ROLE: STAFF GUDANG (`gudang@cepatkirim.id`)
**Fokus Tugas:** Mengontrol stok fisik barang, menata rak penyimpanan, mencatat arus barang masuk/keluar, dan verifikasi paket.

#### A. Alur Penerimaan Barang Masuk (Inbound):
1. **Login:** Masuk menggunakan akun staff gudang.
2. **Buka Menu:** Klik menu **Stok & Inventaris** pada sidebar.
3. **Pilih Barang:** Cari barang yang baru tiba dari supplier/vendor, lalu klik ikon mata (**Detail**).
4. **Catat Barang Masuk:**
   - Klik tombol hijau **"Barang Masuk (Inbound)"**.
   - Masukkan **Jumlah Masuk** (misal: 50 Roll / Pcs).
   - Isi **Sumber / Asal Barang** (misal: *Supplier PT Prima Logistik / Surat Jalan No. 123*).
   - Masukkan catatan jika ada, lalu klik **Simpan**.
5. **Hasil:** Stok barang otomatis bertambah dan riwayat tercatat di menu **Mutasi Keluar/Masuk**.

#### B. Alur Pengeluaran Barang (Outbound):
1. Buka menu **Stok & Inventaris** &rarr; klik **Detail** barang yang ingin dikeluarkan.
2. Klik tombol merah **"Barang Keluar (Outbound)"**.
3. Masukkan jumlah keluar dan tujuan pengeluaran (misal: *Dipakai untuk packing armada pengiriman / Retur supplier*).
4. Klik **Simpan**. Sistem otomatis memvalidasi ketersediaan stok (tidak bisa minus).

#### C. Alur Stock Opname / Penyesuaian Stok Fisik:
1. Dilakukan berkala jika ada selisih antara data komputer dan hitungan fisik rak.
2. Pada halaman detail barang, klik tombol kuning **"Opname Fisik"**.
3. Ketik jumlah stok fisik yang dihitung di gudang dan tulis alasannya.
4. Klik **Simpan**. Sistem otomatis membuat mutasi tipe *Adjustment*.

#### D. Alur Penataan Rak & Zonasi:
1. Buka menu **Gudang & Zonasi**.
2. Klik tombol **Zonasi & Rak** pada gudang yang dikelola.
3. Klik **Tambah Zona / Rak Baru** untuk mendaftarkan kode rak baru (contoh: `Zona B - Rak 03`).

---

### 2. ROLE: KURIR EKSPEDISI (`kurir@cepatkirim.id`)
**Fokus Tugas:** Mengambil paket dari gudang, melakukan pengantaran ke alamat penerima, dan memperbarui status kiriman secara real-time.

#### A. Alur Menjalankan Pengantaran Paket:
1. **Login:** Masuk menggunakan akun kurir.
2. **Cek Tugas Antar:** Buka menu **Pengiriman & Resi**.
3. **Pilih Paket:** Cari resi yang ditugaskan kepada Anda (misal paket tujuan Tebing Tinggi / Belawan).
4. **Bawa Paket Berangkat:**
   - Klik **Detail** resi tersebut.
   - Klik tombol biru **"Update Status Logistik"**.
   - Ubah status menjadi: **`Sedang Diantar Kurir`**.
   - Masukkan lokasi saat ini (misal: *Jalan Lintas Tebing Tinggi*).
   - Tulis deskripsi singkat: *Paket dibawa kurir menuju alamat rumah penerima*.
   - Klik **Simpan Status**.

#### B. Alur Saat Paket Berhasil Diserahkan (Closing Delivery):
1. Setelah tiba di rumah/kantor penerima dan paket diserahkan:
2. Buka detail resi &rarr; klik **"Update Status Logistik"**.
3. Pilih status: **`Terkirim`**.
4. Masukkan lokasi pengantaran dan isi nama penerima di kolom **Nama Penerima Paket (Yang Tanda Tangan)** (misal: *Ibu Siti (Istri Penerima)* atau *Pak Joko (Security)*).
5. Klik **Simpan Status**. Paket resmi selesai terkirim (*Delivered*).

---

### 3. ROLE: ADMINISTRATOR SISTEM (`admin@cepatkirim.id`)
**Fokus Tugas:** Mengelola seluruh data master, menerbitkan resi pengiriman baru, mendaftarkan gudang baru, dan pengadaan barang.

#### A. Alur Pembuatan Resi & Surat Jalan Baru:
1. Buka menu **Pengiriman & Resi** &rarr; klik tombol **"Buat Resi Pengiriman Baru"**.
2. Sistem otomatis membuat nomor resi resmi unik (misal: `CKN-20250115-XXXX`).
3. **Pilih Layanan & Gudang:**
   - Pilih jenis layanan: *Reguler*, *Express (Next Day)*, atau *Kargo (Berat)*.
   - Pilih Gudang Asal penyerahan paket dan Gudang Tujuan (jika antar kota).
4. **Isi Data Pengirim & Penerima:** Nama, no telp, alamat lengkap, dan kota tujuan.
5. **Rincian Paket:** Masukkan nama barang, jumlah koli, berat, ongkos kirim, dan metode bayar (*Lunas / COD*).
6. **Tugaskan Kurir:** Pilih kurir yang akan mengantarkan paket.
7. Klik **"Terbitkan Resi & Surat Jalan"**.
8. Klik tombol **"Cetak Surat Jalan"** untuk mencetak bukti fisik rangkap tiga (Pengirim, Gudang, Penerima).

#### B. Alur Pengadaan Barang ke Supplier (Purchase Order):
1. Jika ada stok yang menipis (lihat alert merah di Dashboard), buka menu **Purchase Order (PO)**.
2. Klik **"Buat Purchase Order Baru"**.
3. Pilih nama mitra supplier, gudang penerima, tanggal pemesanan, dan rincian barang serta estimasi harga.
4. Klik **Terbitkan Purchase Order**.

---

### 4. ROLE: MANAJER OPERASIONAL (`manajer@cepatkirim.id`)
**Fokus Tugas:** Memantau indikator kinerja (KPI) logistik, evaluasi keterlambatan paket, persetujuan PO, dan penandatanganan rekap laporan.

#### A. Alur Monitoring Operasional Harian:
1. **Login:** Masuk menggunakan akun manajer.
2. **Pantau Dashboard KPI:**
   - Pantau kotak **Stok Kritis**: barang mana saja yang perlu segera di-reorder.
   - Pantau **Pengiriman Aktif**: berapa paket yang sedang berjalan di jalan raya.
   - Pantau **Chart Donat**: persentase status paket (berapa % terkirim vs dalam perjalanan).

#### B. Alur Cetak Laporan Rekapitulasi:
1. Buka menu **Laporan & Cetak**.
2. Pilih tab yang ingin dilaporkan:
   - **Laporan Stok Barang:** Mengetahui sisa unit dan total nilai aset gudang (Rp).
   - **Laporan Mutasi Keluar/Masuk:** Mengetahui rekap barang keluar masuk per rentang waktu.
   - **Laporan Pengiriman Logistik:** Mengetahui rekap ongkir dan paket yang selesai diantar.
3. Klik tombol **"Cetak Laporan (Print / PDF)"** untuk mencetak dokumen bertanda tangan resmi manajer.

---

### 5. PELANGGAN / PUBLIK (Tanpa Perlu Login)
**Fokus Kebutuhan:** Melacak posisi paket kiriman secara mandiri kapan saja.

#### Alur Cek Resi:
1. Buka alamat utama web: **`http://127.0.0.1:8000`** (atau menu **Cek Resi Publik**).
2. Ketikkan Nomor Resi di kolom pencarian (contoh: `CKN-20250115-001`).
3. Klik tombol **Lacak Resi**.
4. **Hasil Tampilan:**
   - Status terkini paket (misal: *Sedang Diantar Kurir*).
   - Data kota asal dan kota tujuan.
   - **Timeline perjalanan paket:** Menampilkan jam demi jam pergerakan paket dari loket asal, truk logistik antar kota, hingga penyerahan ke penerima.

---

## BAGIAN 2: SOP ALUR OPERASIONAL SETIAP SORE (CLOSING ROUTINE)

Setiap sore hari (pukul 16:30 – 17:30 WIB) menjelang operasional gudang selesai, seluruh tim wajib melakukan alur penutupan harian (*closing*) berikut:

```
  PUKUL 16:30               PUKUL 17:00                 PUKUL 17:15               PUKUL 17:30
┌──────────────┐          ┌──────────────┐            ┌──────────────┐          ┌──────────────┐
│ KURIR KEMBALI│ ───────> │ STAFF GUDANG │ ─────────> │ MANAJER CEK  │ ───────> │ GUDANG KUNCI │
│  SETOR RESI  │          │ OPNAME MUTASI│            │ CETAK LAPORAN│          │  & BACKUP    │
└──────────────┘          └──────────────┘            └──────────────┘          └──────────────┘
```

| Waktu | Pelaksana | Aktivitas yang Dilakukan di Sistem |
|---|---|---|
| **16:30 WIB** | **Kurir** | 1. Kurir kembali ke gudang pusat setelah rute selesai.<br>2. Buka sistem &rarr; pastikan seluruh resi yang diantar sudah di-update menjadi **`Terkirim`** lengkap dengan nama penerima.<br>3. Jika ada paket gagal antar (penerima tidak di rumah), update status menjadi **`Gagal / Retur`** dengan keterangan alasan yang jelas.<br>4. Menyerahkan surat jalan bertanda tangan fisik ke staff gudang. |
| **17:00 WIB** | **Staff Gudang** | 1. Memeriksa menu **Mutasi Keluar/Masuk** untuk mencocokkan total barang yang keluar dan masuk hari itu.<br>2. Mengecek apakah ada paket retur kurir yang harus disimpan kembali ke rak penyimpanan.<br>3. Buka menu **Stok & Inventaris** &rarr; periksa apakah ada barang yang menyala **merah (Stok Kritis)** untuk dilaporkan ke Manajer. |
| **17:15 WIB** | **Manajer Operasional** | 1. Buka **Dashboard KPI**: memeriksa tingkat penyelesaian pengiriman hari itu (*Delivery Success Rate*).<br>2. Buka menu **Laporan & Cetak** &rarr; cetak **Rekapitulasi Pengiriman Harian** dan **Mutasi Stok** sebagai arsip harian.<br>3. Jika ada stok bahan penting (seperti lakban / boks packaging) yang menipis, terbitkan **Purchase Order (PO)** sore itu juga agar besok pagi supplier langsung memproses. |
| **17:30 WIB** | **Admin / IT** | 1. Memastikan seluruh sesi operasional tersimpan di database `db_cepatkirim`.<br>2. Seluruh user logout dari sistem.<br>3. Gudang resmi ditutup untuk operasional hari tersebut. |
