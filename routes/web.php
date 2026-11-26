<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Public Routes (Akses Bebas Tanpa Login)
|--------------------------------------------------------------------------
*/
// Halaman Cek Resi Publik CV Cepat Kirim Nusantara
Route::get('/', [PublicTrackingController::class, 'index'])->name('public.tracking');
Route::get('/tracking', [PublicTrackingController::class, 'index'])->name('public.tracking.alias');

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Application Routes (Wajib Login & Cek Hak Akses Role)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // 1. DASHBOARD UTAMA (Tampilan menyesuaikan otomatis per Role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. MODUL PENGIRIMAN & RESI
    // Pembuatan Resi Baru & Cetak Surat Jalan (Hanya Admin & Staff Gudang) - Wajib didefinisikan sebelum /{shipment}
    Route::middleware('role:admin,staff_gudang')->group(function () {
        Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
        Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
        Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
        Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])->name('shipments.update');
        Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');
        Route::get('/shipments/{shipment}/print', [ShipmentController::class, 'print'])->name('shipments.print');
    });

    // Detail & Pelacakan Pengiriman (Bisa dibuka oleh Kurir, Gudang, Manajer, Admin)
    Route::middleware('role:admin,staff_gudang,kurir,manajer')->group(function () {
        Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
        Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
        Route::post('/shipments/{shipment}/update-status', [ShipmentController::class, 'updateStatus'])->name('shipments.update-status');
    });

    // 3. OPERASIONAL GUDANG & STOK
    // Mutasi Masuk/Keluar, Tambah Barang/Gudang - Wajib sebelum /{item} dan /{warehouse}
    Route::middleware('role:admin,staff_gudang')->group(function () {
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        
        Route::post('/items/{item}/stock-in', [ItemController::class, 'stockIn'])->name('items.stock-in');
        Route::post('/items/{item}/stock-out', [ItemController::class, 'stockOut'])->name('items.stock-out');
        Route::post('/items/{item}/adjust-stock', [ItemController::class, 'adjustStock'])->name('items.adjust-stock');

        Route::get('/warehouses/create', [WarehouseController::class, 'create'])->name('warehouses.create');
        Route::post('/warehouses', [WarehouseController::class, 'store'])->name('warehouses.store');
        Route::get('/warehouses/{warehouse}/edit', [WarehouseController::class, 'edit'])->name('warehouses.edit');
        Route::put('/warehouses/{warehouse}', [WarehouseController::class, 'update'])->name('warehouses.update');
        Route::delete('/warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->name('warehouses.destroy');
        Route::post('/warehouses/{warehouse}/zones', [WarehouseController::class, 'storeZone'])->name('warehouses.zones.store');
        Route::delete('/zones/{zone}', [WarehouseController::class, 'destroyZone'])->name('warehouses.zones.destroy');
    });

    // Monitoring Stok & Gudang (Hanya Staff Gudang, Manajer, Admin)
    Route::middleware('role:admin,staff_gudang,manajer')->group(function () {
        Route::get('/items', [ItemController::class, 'index'])->name('items.index');
        Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
        Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
        Route::get('/warehouses', [WarehouseController::class, 'index'])->name('warehouses.index');
        Route::get('/warehouses/{warehouse}', [WarehouseController::class, 'show'])->name('warehouses.show');
    });

    // 4. MODUL PENGADAAN & LAPORAN AUDIT (Hanya Manajer Operasional & Admin)
    Route::middleware('role:admin,manajer')->group(function () {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('purchase-orders', PurchaseOrderController::class);
        Route::post('/purchase-orders/{purchaseOrder}/update-status', [PurchaseOrderController::class, 'updateStatus'])->name('purchase-orders.update-status');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    });

    // 5. ADMINISTRASI PENGGUNA (Hanya Administrator Utama)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

});
