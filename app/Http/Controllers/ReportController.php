<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Shipment;
use App\Models\StockMovement;
use App\Models\Warehouse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->get('type', 'stock');
        $warehouses = Warehouse::all();

        $stockData = null;
        $movementData = null;
        $shipmentData = null;

        if ($reportType === 'stock') {
            $query = Item::with('warehouse', 'zone');
            if ($request->filled('warehouse_id')) {
                $query->where('warehouse_id', $request->warehouse_id);
            }
            $stockData = $query->orderBy('warehouse_id')->orderBy('name')->get();
        } elseif ($reportType === 'movements') {
            $query = StockMovement::with('item', 'warehouse', 'user');
            if ($request->filled('warehouse_id')) {
                $query->where('warehouse_id', $request->warehouse_id);
            }
            if ($request->filled('movement_type')) {
                $query->where('type', $request->movement_type);
            }
            $movementData = $query->latest()->get();
        } elseif ($reportType === 'shipments') {
            $query = Shipment::with('originWarehouse', 'destWarehouse', 'courier');
            if ($request->filled('status')) {
                $query->where('current_status', $request->status);
            }
            $shipmentData = $query->latest()->get();
        }

        return view('reports.index', compact(
            'reportType',
            'warehouses',
            'stockData',
            'movementData',
            'shipmentData'
        ));
    }

    public function print(Request $request)
    {
        $reportType = $request->get('type', 'stock');
        $warehouse = $request->filled('warehouse_id') ? Warehouse::find($request->warehouse_id) : null;

        $items = null;
        $movements = null;
        $shipments = null;

        if ($reportType === 'stock') {
            $query = Item::with('warehouse', 'zone');
            if ($warehouse) $query->where('warehouse_id', $warehouse->id);
            $items = $query->get();
        } elseif ($reportType === 'movements') {
            $query = StockMovement::with('item', 'warehouse', 'user');
            if ($warehouse) $query->where('warehouse_id', $warehouse->id);
            $movements = $query->latest()->get();
        } elseif ($reportType === 'shipments') {
            $shipments = Shipment::with('originWarehouse', 'destWarehouse')->latest()->get();
        }

        return view('reports.print', compact('reportType', 'warehouse', 'items', 'movements', 'shipments'));
    }
}
