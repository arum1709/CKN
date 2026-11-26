<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VERIFIKASI SISTEM GUDANG & LOGISTIK CV CEPAT KIRIM NUSANTARA ===\n";
echo "1. Total Pengguna (Users): " . App\Models\User::count() . "\n";
foreach (App\Models\User::all() as $u) {
    echo "   - {$u->name} [Role: {$u->role}] ({$u->email})\n";
}

echo "\n2. Total Gudang (Warehouses): " . App\Models\Warehouse::count() . "\n";
foreach (App\Models\Warehouse::with('zones')->get() as $w) {
    echo "   - [{$w->code}] {$w->name} ({$w->city}) - {$w->zones->count()} Zonasi/Rak\n";
}

echo "\n3. Total Master Barang (Items): " . App\Models\Item::count() . "\n";
foreach (App\Models\Item::with('warehouse')->get() as $it) {
    $alert = $it->isLowStock() ? " [ALERT: STOK MENIPIS!]" : "";
    echo "   - [{$it->sku}] {$it->name} | Stok: {$it->current_stock} {$it->unit} (Min: {$it->minimum_stock}){$alert}\n";
}

echo "\n4. Total Pengiriman (Shipments): " . App\Models\Shipment::count() . "\n";
foreach (App\Models\Shipment::with('originWarehouse')->get() as $sh) {
    echo "   - Resi: {$sh->tracking_number} | Status: {$sh->current_status} | Dari: {$sh->sender_name} -> Ke: {$sh->receiver_name} ({$sh->receiver_city})\n";
}

echo "\n5. Total Purchase Orders (PO): " . App\Models\PurchaseOrder::count() . "\n";
foreach (App\Models\PurchaseOrder::with('supplier')->get() as $po) {
    echo "   - {$po->po_number} ke {$po->supplier->name} | Status: {$po->status} | Nilai: Rp " . number_format($po->total_amount, 0, ',', '.') . "\n";
}

echo "\nSTATUS: SEMUA MODEL, DATABASE, DAN RELASI TERHUBUNG DENGAN SUKSES! [OK]\n";
