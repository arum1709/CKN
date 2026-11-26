<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseZone;
use App\Models\Supplier;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\ShipmentLog;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Administrator Sistem',
            'email' => 'admin@cepatkirim.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'status' => 'active',
        ]);

        $gudang = User::create([
            'name' => 'Budi Santoso (Staff Gudang)',
            'email' => 'gudang@cepatkirim.id',
            'password' => Hash::make('password123'),
            'role' => 'staff_gudang',
            'phone' => '081298765432',
            'status' => 'active',
        ]);

        $kurir = User::create([
            'name' => 'Rian Pratama (Kurir)',
            'email' => 'kurir@cepatkirim.id',
            'password' => Hash::make('password123'),
            'role' => 'kurir',
            'phone' => '085211223344',
            'status' => 'active',
        ]);

        $manajer = User::create([
            'name' => 'Andreas Sihite (Manajer Proyek)',
            'email' => 'manajer@cepatkirim.id',
            'password' => Hash::make('password123'),
            'role' => 'manajer',
            'phone' => '082155667788',
            'status' => 'active',
        ]);

        // 2. Warehouses
        $wMedan = Warehouse::create([
            'code' => 'GDG-MDN-01',
            'name' => 'Gudang Pusat Medan',
            'city' => 'Medan',
            'address' => 'Jl. Gatot Subroto No. 120, Medan, Sumatera Utara',
            'phone' => '061-8451234',
            'manager_name' => 'Ahmad Fauzi',
            'capacity_m3' => 1200.00,
            'status' => 'active',
        ]);

        $wBelawan = Warehouse::create([
            'code' => 'GDG-BLW-02',
            'name' => 'Gudang Distribusi Belawan',
            'city' => 'Medan / Belawan',
            'address' => 'Jl. Pelabuhan Raya No. 45, Belawan',
            'phone' => '061-6941122',
            'manager_name' => 'Supriadi',
            'capacity_m3' => 850.00,
            'status' => 'active',
        ]);

        $wTebing = Warehouse::create([
            'code' => 'GDG-TBT-03',
            'name' => 'Hub Transit Tebing Tinggi',
            'city' => 'Tebing Tinggi',
            'address' => 'Jl. Sudirman No. 88, Tebing Tinggi',
            'phone' => '0621-22445',
            'manager_name' => 'Dedi Irawan',
            'capacity_m3' => 500.00,
            'status' => 'active',
        ]);

        // 3. Warehouse Zones
        $zA = WarehouseZone::create([
            'warehouse_id' => $wMedan->id,
            'zone_name' => 'Zona A - Elektronik & Gadget',
            'rack_code' => 'RAK-A1',
            'category_stored' => 'Elektronik',
            'description' => 'Area ber-AC untuk barang elektronik sensitif suhu',
        ]);

        $zB = WarehouseZone::create([
            'warehouse_id' => $wMedan->id,
            'zone_name' => 'Zona B - Fast Moving Consumer Goods',
            'rack_code' => 'RAK-B1',
            'category_stored' => 'FMCG / Makanan Kering',
            'description' => 'Area dekat pintu keluar untuk pemrosesan cepat',
        ]);

        $zC = WarehouseZone::create([
            'warehouse_id' => $wMedan->id,
            'zone_name' => 'Zona C - Bahan Pengemasan & Lakban',
            'rack_code' => 'RAK-C1',
            'category_stored' => 'Packaging',
            'description' => 'Rak bahan penunjang packing kiriman',
        ]);

        $zBel = WarehouseZone::create([
            'warehouse_id' => $wBelawan->id,
            'zone_name' => 'Zona Utama Belawan',
            'rack_code' => 'RAK-BLW-01',
            'category_stored' => 'Kargo Umum',
            'description' => 'Penyimpanan barang kargo sebelum didistribusikan',
        ]);

        // 4. Suppliers
        $sup1 = Supplier::create([
            'code' => 'SUP-001',
            'name' => 'PT Prima Logistik Packaging',
            'contact_person' => 'Ibu Ratna',
            'phone' => '081399887766',
            'email' => 'sales@primalogistikpack.co.id',
            'address' => 'Kawasan Industri KIM 2, Mabar, Medan',
            'status' => 'active',
        ]);

        $sup2 = Supplier::create([
            'code' => 'SUP-002',
            'name' => 'CV Surya Elektronik Sumatera',
            'contact_person' => 'Bapak Chandra',
            'phone' => '082144556677',
            'email' => 'order@suryaelektronik.com',
            'address' => 'Jl. Asia No. 200, Medan',
            'status' => 'active',
        ]);

        $sup3 = Supplier::create([
            'code' => 'SUP-003',
            'name' => 'PT Andalas Distribusi Ritel',
            'contact_person' => 'Bapak Joko',
            'phone' => '081233445566',
            'email' => 'andalas.retail@gmail.com',
            'address' => 'Jl. Brigjend Katamso No. 15, Medan',
            'status' => 'active',
        ]);

        // 5. Items (Barang)
        $item1 = Item::create([
            'sku' => 'BRG-ELK-001',
            'barcode' => '8991001002001',
            'name' => 'Monitor LED 24 Inch Full HD',
            'category' => 'Elektronik',
            'unit' => 'Unit',
            'weight_kg' => 3.50,
            'warehouse_id' => $wMedan->id,
            'zone_id' => $zA->id,
            'minimum_stock' => 10,
            'current_stock' => 35,
            'unit_price' => 1450000.00,
            'description' => 'Monitor komputer untuk kebutuhan display kantor/toko',
            'status' => 'active',
        ]);

        $item2 = Item::create([
            'sku' => 'BRG-ELK-002',
            'barcode' => '8991001002002',
            'name' => 'Barcode Scanner Wireless 2D Handheld',
            'category' => 'Elektronik',
            'unit' => 'Pcs',
            'weight_kg' => 0.40,
            'warehouse_id' => $wMedan->id,
            'zone_id' => $zA->id,
            'minimum_stock' => 15,
            'current_stock' => 4, // ALERT LOW STOCK!
            'unit_price' => 650000.00,
            'description' => 'Scanner barcode QR dan 1D untuk operasional kasir & gudang',
            'status' => 'active',
        ]);

        $item3 = Item::create([
            'sku' => 'BRG-PKG-001',
            'barcode' => '8991001003001',
            'name' => 'Lakban Fragile Merah Tebal 100 Meter',
            'category' => 'Packaging',
            'unit' => 'Roll',
            'weight_kg' => 0.25,
            'warehouse_id' => $wMedan->id,
            'zone_id' => $zC->id,
            'minimum_stock' => 20,
            'current_stock' => 5, // ALERT LOW STOCK!
            'unit_price' => 18000.00,
            'description' => 'Pita perekat peringatan barang mudah pecah',
            'status' => 'active',
        ]);

        $item4 = Item::create([
            'sku' => 'BRG-FMC-001',
            'barcode' => '8991001004001',
            'name' => 'Minyak Goreng Sawit Kemasan 2 Liter',
            'category' => 'FMCG',
            'unit' => 'Pouch',
            'weight_kg' => 1.85,
            'warehouse_id' => $wMedan->id,
            'zone_id' => $zB->id,
            'minimum_stock' => 50,
            'current_stock' => 150,
            'unit_price' => 34000.00,
            'description' => 'Produk sembako kebutuhan ritel supermarket',
            'status' => 'active',
        ]);

        $item5 = Item::create([
            'sku' => 'BRG-SPR-001',
            'barcode' => '8991001005001',
            'name' => 'Kardus Box Double Wall 40x30x30 cm',
            'category' => 'Packaging',
            'unit' => 'Pcs',
            'weight_kg' => 0.50,
            'warehouse_id' => $wBelawan->id,
            'zone_id' => $zBel->id,
            'minimum_stock' => 100,
            'current_stock' => 320,
            'unit_price' => 12500.00,
            'description' => 'Karton boks tebal untuk pengiriman ekspedisi antar pulau',
            'status' => 'active',
        ]);

        // 6. Stock Movements (In/Out)
        StockMovement::create([
            'reference_no' => 'IN-202501-001',
            'type' => 'in',
            'item_id' => $item1->id,
            'warehouse_id' => $wMedan->id,
            'quantity' => 35,
            'stock_before' => 0,
            'stock_after' => 35,
            'source_destination' => 'Supplier: CV Surya Elektronik Sumatera',
            'user_id' => $gudang->id,
            'notes' => 'Penerimaan stok awal dari supplier sesuai PO-001',
        ]);

        StockMovement::create([
            'reference_no' => 'IN-202501-002',
            'type' => 'in',
            'item_id' => $item4->id,
            'warehouse_id' => $wMedan->id,
            'quantity' => 150,
            'stock_before' => 0,
            'stock_after' => 150,
            'source_destination' => 'Supplier: PT Andalas Distribusi Ritel',
            'user_id' => $gudang->id,
            'notes' => 'Penerimaan rutin pasokan sembako',
        ]);

        StockMovement::create([
            'reference_no' => 'OUT-202501-001',
            'type' => 'out',
            'item_id' => $item2->id,
            'warehouse_id' => $wMedan->id,
            'quantity' => 6,
            'stock_before' => 10,
            'stock_after' => 4,
            'source_destination' => 'Surat Jalan / Pengiriman CKN-20250115-001',
            'user_id' => $gudang->id,
            'notes' => 'Pengeluaran barang pesanan toko elektronik di Tebing Tinggi',
        ]);

        // 7. Shipments & Resi
        $ship1 = Shipment::create([
            'tracking_number' => 'CKN-20250115-001',
            'service_type' => 'Express (Next Day)',
            'sender_name' => 'Toko Komputer Maju Medan',
            'sender_phone' => '081234112233',
            'sender_address' => 'Jl. Sekip No. 10, Medan Petisah',
            'sender_city' => 'Medan',
            'receiver_name' => 'Bapak Hendra Wijaya',
            'receiver_phone' => '085288990011',
            'receiver_address' => 'Jl. Pahlawan No. 42, Rambung, Tebing Tinggi',
            'receiver_city' => 'Tebing Tinggi',
            'warehouse_origin_id' => $wMedan->id,
            'warehouse_dest_id' => $wTebing->id,
            'courier_id' => $kurir->id,
            'total_weight' => 2.50,
            'shipping_cost' => 45000.00,
            'payment_status' => 'Lunas',
            'current_status' => 'Sedang Diantar Kurir',
            'notes' => 'Harap jangan dibanting, paket fragile elektronik',
        ]);

        ShipmentItem::create([
            'shipment_id' => $ship1->id,
            'item_name' => 'Barcode Scanner Wireless Handheld',
            'quantity' => 2,
            'weight' => 1.00,
            'notes' => 'Kondisi tersegel rapi',
        ]);

        ShipmentLog::create([
            'shipment_id' => $ship1->id,
            'status' => 'Diterima di Gudang Asal',
            'location' => 'Gudang Pusat Medan',
            'description' => 'Paket telah diterima di loket drop point Gudang Medan dan diverifikasi berat.',
            'recorded_by' => $gudang->id,
            'created_at' => now()->subHours(10),
        ]);

        ShipmentLog::create([
            'shipment_id' => $ship1->id,
            'status' => 'Dalam Perjalanan Antar Gudang',
            'location' => 'Armada Truk Logistik (Medan -> Tebing Tinggi)',
            'description' => 'Paket berangkat dari Hub Gudang Medan menuju Hub Transit Tebing Tinggi.',
            'recorded_by' => $gudang->id,
            'created_at' => now()->subHours(6),
        ]);

        ShipmentLog::create([
            'shipment_id' => $ship1->id,
            'status' => 'Tiba di Gudang Tujuan',
            'location' => 'Hub Transit Tebing Tinggi',
            'description' => 'Paket telah tiba dan disortir untuk pengantaran wilayah Tebing Tinggi.',
            'recorded_by' => $admin->id,
            'created_at' => now()->subHours(3),
        ]);

        ShipmentLog::create([
            'shipment_id' => $ship1->id,
            'status' => 'Sedang Diantar Kurir',
            'location' => 'Kecamatan Rambung, Tebing Tinggi',
            'description' => 'Paket sedang dibawa oleh kurir Rian Pratama menuju alamat penerima.',
            'recorded_by' => $kurir->id,
            'created_at' => now()->subHour(1),
        ]);

        // Shipment 2 (Terkirim)
        $ship2 = Shipment::create([
            'tracking_number' => 'CKN-20250114-089',
            'service_type' => 'Reguler',
            'sender_name' => 'Ibu Maya Lestari',
            'sender_phone' => '082166778899',
            'sender_address' => 'Jl. Setia Budi No. 150, Medan',
            'sender_city' => 'Medan',
            'receiver_name' => 'PT Mitra Sejati Belawan',
            'receiver_phone' => '061-6923456',
            'receiver_address' => 'Kawasan Pelabuhan Dermaga 3, Belawan',
            'receiver_city' => 'Belawan',
            'warehouse_origin_id' => $wMedan->id,
            'warehouse_dest_id' => $wBelawan->id,
            'courier_id' => $kurir->id,
            'total_weight' => 5.00,
            'shipping_cost' => 35000.00,
            'payment_status' => 'Lunas',
            'current_status' => 'Terkirim',
            'recipient_signature_name' => 'Pak Joko (Security)',
            'delivered_at' => now()->subHours(4),
            'notes' => 'Dokumen & sampel bahan kemasan',
        ]);

        ShipmentItem::create([
            'shipment_id' => $ship2->id,
            'item_name' => 'Buku Manual & Sampel Karton',
            'quantity' => 1,
            'weight' => 5.00,
            'notes' => 'Sampel box 40x30',
        ]);

        ShipmentLog::create([
            'shipment_id' => $ship2->id,
            'status' => 'Diterima di Gudang Asal',
            'location' => 'Gudang Pusat Medan',
            'description' => 'Paket diserahkan oleh pengirim di Hub Medan.',
            'recorded_by' => $gudang->id,
            'created_at' => now()->subDays(1),
        ]);

        ShipmentLog::create([
            'shipment_id' => $ship2->id,
            'status' => 'Terkirim',
            'location' => 'Kawasan Pelabuhan Dermaga 3, Belawan',
            'description' => 'Paket telah berhasil diterima oleh Pak Joko (Security). Resi selesai.',
            'recorded_by' => $kurir->id,
            'created_at' => now()->subHours(4),
        ]);

        // Shipment 3 (Baru Masuk Gudang)
        $ship3 = Shipment::create([
            'tracking_number' => 'CKN-20250115-002',
            'service_type' => 'Kargo (Berat)',
            'sender_name' => 'CV Deli Sparepart Motor',
            'sender_phone' => '081377889900',
            'sender_address' => 'Jl. Krakatau No. 80, Medan',
            'sender_city' => 'Medan',
            'receiver_name' => 'Bengkel Cemerlang Jaya',
            'receiver_phone' => '085299001122',
            'receiver_address' => 'Jl. SM Raja No. 25, Tebing Tinggi',
            'receiver_city' => 'Tebing Tinggi',
            'warehouse_origin_id' => $wMedan->id,
            'warehouse_dest_id' => $wTebing->id,
            'courier_id' => null,
            'total_weight' => 28.00,
            'shipping_cost' => 140000.00,
            'payment_status' => 'COD',
            'current_status' => 'Diterima di Gudang Asal',
            'notes' => 'Sparepart mesin motor 1 peti kayu',
        ]);

        ShipmentItem::create([
            'shipment_id' => $ship3->id,
            'item_name' => 'Sparepart Mesin Motor Peti Kayu',
            'quantity' => 1,
            'weight' => 28.00,
            'notes' => 'Peti kayu',
        ]);

        ShipmentLog::create([
            'shipment_id' => $ship3->id,
            'status' => 'Diterima di Gudang Asal',
            'location' => 'Gudang Pusat Medan',
            'description' => 'Paket kargo 28 kg diterima di loket kargo Gudang Medan.',
            'recorded_by' => $gudang->id,
            'created_at' => now()->subHours(2),
        ]);

        // 8. Purchase Orders (PO)
        $po1 = PurchaseOrder::create([
            'po_number' => 'PO-CKN-202501-001',
            'supplier_id' => $sup1->id,
            'warehouse_id' => $wMedan->id,
            'order_date' => now()->subDays(3)->toDateString(),
            'expected_date' => now()->addDays(2)->toDateString(),
            'status' => 'Dipesan',
            'total_amount' => 900000.00,
            'notes' => 'Restock darurat lakban fragile karena stok gudang menipis',
            'created_by' => $admin->id,
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po1->id,
            'item_id' => $item3->id,
            'quantity_ordered' => 50,
            'quantity_received' => 0,
            'unit_price' => 18000.00,
            'subtotal' => 900000.00,
        ]);
    }
}
