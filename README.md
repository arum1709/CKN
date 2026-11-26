# CKN - CV Cepat Kirim Nusantara
## Sistem Informasi Manajemen Gudang & Logistik

Sistem Informasi terintegrasi untuk manajemen pergudangan (*Warehouse Management System* / WMS) dan pelacakan pengiriman logistik secara real-time. Dibangun menggunakan framework **Laravel 12**, **PHP 8.2**, **SQLite / MySQL**, dan **Bootstrap 5**.

---

### 🚀 Cara Menjalankan Sistem

1. Buka folder `projekuas` di terminal (PowerShell / Command Prompt):
   ```bash
   cd "d:\KULIAH\SEMESTER 5\MANAJEMEN PROYEK TI\projekuas"
   ```
2. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
   Atau cukup klik dua kali file **`jalankan_aplikasi.bat`**.

3. Buka browser dan akses alamat:
   - **Laman Utama & Cek Resi Publik:** [http://127.0.0.1:8000](http://127.0.0.1:8000)
   - **Laman Login Staff / Admin:** [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)

---

### 🔑 Akun Demo Pengujian (Login)

| Role / Jabatan | Email | Password |
|---|---|---|
| **Administrator** | `admin@cepatkirim.id` | `password123` |
| **Staff Gudang** | `gudang@cepatkirim.id` | `password123` |
| **Kurir** | `kurir@cepatkirim.id` | `password123` |
| **Manajer Operasional** | `manajer@cepatkirim.id` | `password123` |

*(Di halaman login juga disediakan tombol kartu klik cepat untuk otomatis mengisi email dan password).*

---

### 📦 Contoh Nomor Resi untuk Cek Resi Publik:
- `CKN-20250115-001` (Status: Sedang Diantar Kurir ke Tebing Tinggi)
- `CKN-20250114-089` (Status: Sukses Terkirim di Belawan)
- `CKN-20250115-002` (Status: Paket Kargo Baru Masuk di Gudang Medan)

---

### 🛠️ Fitur & Modul Utama yang Telah Selesai Dibangun:
1. **Dashboard KPI & Visualisasi:** Ringkasan metrik stok, pengiriman aktif, peringatan stok minimum, dan grafik Chart.js status pengiriman.
2. **Manajemen Gudang & Zonasi/Rak:** Master data lokasi gudang, kapasitas m³, penanggung jawab, dan pembagian zona rak penyimpanan.
3. **Manajemen Stok & Inventaris:**
   - Katalog master barang (SKU, barcode, kategori, berat, harga).
   - Indikator peringatan otomatis stok menipis (*low stock alert*).
   - Pencatatan transaksi **Barang Masuk (Inbound)**.
   - Pencatatan transaksi **Barang Keluar (Outbound)** dengan validasi stok.
   - **Opname Fisik (Stock Adjustment)** untuk sinkronisasi audit fisik.
4. **Log Mutasi Stok:** Riwayat lengkap arus barang masuk/keluar per waktu, jumlah, dan operator.
5. **Manajemen Pengiriman & Tracking Logistik:**
   - Penerbitan surat jalan & nomor resi unik (`CKN-YYYYMMDD-XXXX`).
   - Informasi lengkap pengirim dan penerima.
   - Penugasan kurir ekspedisi.
   - Pembaruan timeline status kiriman real-time.
   - **Format Cetak Surat Jalan Resmi (A4 print-ready).**
6. **Layanan Cek Resi Publik:** Halaman pelacakan yang dapat diakses siapa saja tanpa perlu login cukup memasukkan nomor resi.
7. **Manajemen Supplier & Purchase Order (PO):** Pengelolaan mitra vendor dan pembuatan PO pengadaan barang ke supplier.
8. **Pusat Laporan & Rekapitulasi:** Laporan stok barang, laporan mutasi, dan laporan pengiriman dilengkapi fitur cetak / export print.
