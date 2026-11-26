<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Gudang (Warehouses)
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('city');
            $table->text('address');
            $table->string('phone')->nullable();
            $table->string('manager_name')->nullable();
            $table->decimal('capacity_m3', 10, 2)->default(500.00);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 2. Zonasi & Rak Gudang (Warehouse Zones)
        Schema::create('warehouse_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->string('zone_name'); // Zona A, Zona B, dsb
            $table->string('rack_code'); // Rak 01, Rak 02, dsb
            $table->string('category_stored')->nullable(); // Elektronik, Kering, Fragile
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 3. Supplier
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 4. Barang / Stok Inventaris (Items)
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('barcode')->nullable()->index();
            $table->string('name');
            $table->string('category'); // Elektronik, Pakaian, Makanan Kering, Sparepart, Dokumen, dll
            $table->string('unit')->default('Pcs'); // Pcs, Box, Kg, Karung, Palet
            $table->decimal('weight_kg', 8, 2)->default(1.00);
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('zone_id')->nullable()->constrained('warehouse_zones')->onDelete('set null');
            $table->integer('minimum_stock')->default(10);
            $table->integer('current_stock')->default(0);
            $table->decimal('unit_price', 12, 2)->default(0.00);
            $table->text('description')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 5. Mutasi Stok (Stock Movements - In/Out/Adjustment)
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->unique();
            $table->enum('type', ['in', 'out', 'adjustment']);
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->integer('quantity');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('source_destination'); // misal: Supplier PT ABC / Surat Jalan CKN-xxx / Opname Fisik
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. Pengiriman & Resi Logistik (Shipments)
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique()->index();
            $table->string('service_type')->default('Reguler'); // Reguler, Express (Next Day), Kargo (Berat)
            
            // Pengirim
            $table->string('sender_name');
            $table->string('sender_phone');
            $table->text('sender_address');
            $table->string('sender_city');

            // Penerima
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->text('receiver_address');
            $table->string('receiver_city');

            // Gudang & Kurir
            $table->foreignId('warehouse_origin_id')->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('warehouse_dest_id')->nullable()->constrained('warehouses')->onDelete('set null');
            $table->foreignId('courier_id')->nullable()->constrained('users')->onDelete('set null');

            // Detail Paket & Biaya
            $table->decimal('total_weight', 8, 2)->default(1.00);
            $table->decimal('shipping_cost', 12, 2)->default(0.00);
            $table->string('payment_status')->default('Lunas'); // Lunas, COD, Tagihan
            
            // Status Perjalanan
            $table->string('current_status')->default('Diterima di Gudang Asal');
            // Status opsi: 'Menunggu Penjemputan', 'Diterima di Gudang Asal', 'Dalam Perjalanan Antar Gudang', 'Tiba di Gudang Tujuan', 'Sedang Diantar Kurir', 'Terkirim', 'Gagal / Retur'
            
            $table->string('recipient_signature_name')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 7. Barang dalam Pengiriman (Shipment Items)
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('item_name');
            $table->integer('quantity')->default(1);
            $table->decimal('weight', 8, 2)->default(1.00);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 8. Riwayat Tracking Resi (Shipment Logs)
        Schema::create('shipment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('status');
            $table->string('location');
            $table->text('description');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 9. Purchase Orders (PO ke Supplier)
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->date('order_date');
            $table->date('expected_date')->nullable();
            $table->string('status')->default('Dipesan'); // Draft, Dipesan, Sebagian Diterima, Selesai, Dibatalkan
            $table->decimal('total_amount', 14, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 10. Item Purchase Order
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->integer('quantity_ordered');
            $table->integer('quantity_received')->default(0);
            $table->decimal('unit_price', 12, 2)->default(0.00);
            $table->decimal('subtotal', 14, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('shipment_logs');
        Schema::dropIfExists('shipment_items');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('items');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('warehouse_zones');
        Schema::dropIfExists('warehouses');
    }
};
