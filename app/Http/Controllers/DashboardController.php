<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Shipment;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\PurchaseOrder;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        // =========================================================================
        // 1. DASHBOARD KHUSUS KURIR
        // =========================================================================
        if ($role === 'kurir') {
            $myTotalShipments = Shipment::where('courier_id', $user->id)->count();
            $myDelivered = Shipment::where('courier_id', $user->id)->where('current_status', 'Terkirim')->count();
            $myOnDelivery = Shipment::where('courier_id', $user->id)->where('current_status', 'Sedang Diantar Kurir')->count();
            $myPending = Shipment::where('courier_id', $user->id)->whereNotIn('current_status', ['Terkirim', 'Gagal / Retur'])->count();

            $myShipments = Shipment::where('courier_id', $user->id)
                ->with('originWarehouse')
                ->latest()
                ->paginate(10);

            return view('dashboard.kurir', compact(
                'myTotalShipments',
                'myDelivered',
                'myOnDelivery',
                'myPending',
                'myShipments'
            ));
        }

        // =========================================================================
        // 2. DASHBOARD KHUSUS STAFF GUDANG
        // =========================================================================
        if ($role === 'staff_gudang') {
            $totalItems = Item::count();
            $lowStockItems = Item::whereColumn('current_stock', '<=', 'minimum_stock')->with('warehouse', 'zone')->get();
            $totalLowStock = $lowStockItems->count();

            // Mutasi hari ini
            $movementsTodayIn = StockMovement::where('type', 'in')->whereDate('created_at', today())->sum('quantity');
            $movementsTodayOut = StockMovement::where('type', 'out')->whereDate('created_at', today())->sum('quantity');

            // Recent stock movements
            $recentMovements = StockMovement::with('item', 'warehouse', 'user')
                ->latest()
                ->take(8)
                ->get();

            // Daftar gudang & zonasi
            $warehouses = Warehouse::withCount('items', 'zones')->get();

            return view('dashboard.gudang', compact(
                'totalItems',
                'totalLowStock',
                'lowStockItems',
                'movementsTodayIn',
                'movementsTodayOut',
                'recentMovements',
                'warehouses'
            ));
        }

        // =========================================================================
        // 3. DASHBOARD KHUSUS MANAJER OPERASIONAL
        // =========================================================================
        if ($role === 'manajer') {
            $totalInventoryAsset = Item::selectRaw('SUM(current_stock * unit_price) as total')->value('total') ?? 0;
            $totalShippingRevenue = Shipment::sum('shipping_cost') ?? 0;
            
            $totalShipments = Shipment::count();
            $deliveredShipments = Shipment::where('current_status', 'Terkirim')->count();
            $successRate = $totalShipments > 0 ? round(($deliveredShipments / $totalShipments) * 100, 1) : 0;

            $pendingPO = PurchaseOrder::whereIn('status', ['Draft', 'Dipesan'])->with('supplier')->get();
            $totalPendingPO = $pendingPO->count();

            $lowStockCount = Item::whereColumn('current_stock', '<=', 'minimum_stock')->count();

            // Status distribution chart data
            $statusCounts = Shipment::selectRaw('current_status, count(*) as count')
                ->groupBy('current_status')
                ->pluck('count', 'current_status')
                ->toArray();

            // Recent Shipments to monitor
            $recentShipments = Shipment::with('originWarehouse', 'courier')->latest()->take(6)->get();

            return view('dashboard.manajer', compact(
                'totalInventoryAsset',
                'totalShippingRevenue',
                'totalShipments',
                'deliveredShipments',
                'successRate',
                'pendingPO',
                'totalPendingPO',
                'lowStockCount',
                'statusCounts',
                'recentShipments'
            ));
        }

        // =========================================================================
        // 4. DASHBOARD KHUSUS ADMINISTRATOR SISTEM
        // =========================================================================
        $totalUsers = User::count();
        $usersByRole = User::selectRaw('role, count(*) as count')->groupBy('role')->pluck('count', 'role')->toArray();
        $totalWarehouses = Warehouse::count();
        $totalItems = Item::count();
        $totalShipments = Shipment::count();
        $totalSuppliers = Supplier::count();
        
        $recentUsers = User::latest()->take(5)->get();
        $recentShipments = Shipment::with('courier')->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalUsers',
            'usersByRole',
            'totalWarehouses',
            'totalItems',
            'totalShipments',
            'totalSuppliers',
            'recentUsers',
            'recentShipments'
        ));
    }
}
