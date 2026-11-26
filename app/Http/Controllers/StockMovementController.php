<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\Warehouse;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with('item', 'warehouse', 'user');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('item', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            })->orWhere('reference_no', 'like', "%{$search}%");
        }

        $movements = $query->latest()->paginate(20);
        $warehouses = Warehouse::all();

        return view('stock_movements.index', compact('movements', 'warehouses'));
    }
}
