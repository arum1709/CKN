<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Item;
use App\Models\Warehouse;
use App\Models\WarehouseZone;
use App\Models\StockMovement;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('warehouse', 'zone');

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->get('filter') === 'low_stock') {
            $query->whereColumn('current_stock', '<=', 'minimum_stock');
        }

        $items = $query->orderBy('name')->paginate(15);
        $warehouses = Warehouse::where('status', 'active')->get();
        $categories = Item::distinct()->pluck('category')->filter()->toArray();

        return view('items.index', compact('items', 'warehouses', 'categories'));
    }

    public function create()
    {
        $warehouses = Warehouse::with('zones')->where('status', 'active')->get();
        return view('items.create', compact('warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|unique:items,sku',
            'barcode' => 'nullable|string',
            'name' => 'required|string',
            'category' => 'required|string',
            'unit' => 'required|string',
            'weight_kg' => 'required|numeric|min:0.01',
            'warehouse_id' => 'required|exists:warehouses,id',
            'zone_id' => 'nullable|exists:warehouse_zones,id',
            'minimum_stock' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $item = Item::create($validated);

        if ($item->current_stock > 0) {
            StockMovement::create([
                'reference_no' => 'INIT-' . strtoupper(substr(uniqid(), -6)),
                'type' => 'in',
                'item_id' => $item->id,
                'warehouse_id' => $item->warehouse_id,
                'quantity' => $item->current_stock,
                'stock_before' => 0,
                'stock_after' => $item->current_stock,
                'source_destination' => 'Saldo Awal Stok Sistem',
                'user_id' => Auth::id(),
                'notes' => 'Pencatatan saldo awal saat input master barang baru',
            ]);
        }

        return redirect()->route('items.index')->with('success', 'Barang baru berhasil ditambahkan.');
    }

    public function show(Item $item)
    {
        $item->load(['warehouse', 'zone', 'stockMovements' => function($q) {
            $q->with('user')->latest()->take(20);
        }]);

        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $warehouses = Warehouse::with('zones')->where('status', 'active')->get();
        return view('items.edit', compact('item', 'warehouses'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'sku' => 'required|string|unique:items,sku,' . $item->id,
            'barcode' => 'nullable|string',
            'name' => 'required|string',
            'category' => 'required|string',
            'unit' => 'required|string',
            'weight_kg' => 'required|numeric|min:0.01',
            'warehouse_id' => 'required|exists:warehouses,id',
            'zone_id' => 'nullable|exists:warehouse_zones,id',
            'minimum_stock' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }

    // Penerimaan Barang Masuk (Inbound)
    public function stockIn(Request $request, Item $item)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'source' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function() use ($item, $validated) {
            $before = $item->current_stock;
            $after = $before + $validated['quantity'];

            $item->update(['current_stock' => $after]);

            StockMovement::create([
                'reference_no' => 'IN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'type' => 'in',
                'item_id' => $item->id,
                'warehouse_id' => $item->warehouse_id,
                'quantity' => $validated['quantity'],
                'stock_before' => $before,
                'stock_after' => $after,
                'source_destination' => $validated['source'],
                'user_id' => Auth::id(),
                'notes' => $validated['notes'],
            ]);
        });

        return back()->with('success', "Stok masuk sebanyak {$validated['quantity']} {$item->unit} berhasil dicatat.");
    }

    // Pengeluaran Barang Keluar (Outbound)
    public function stockOut(Request $request, Item $item)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $item->current_stock,
            'destination' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function() use ($item, $validated) {
            $before = $item->current_stock;
            $after = $before - $validated['quantity'];

            $item->update(['current_stock' => $after]);

            StockMovement::create([
                'reference_no' => 'OUT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'type' => 'out',
                'item_id' => $item->id,
                'warehouse_id' => $item->warehouse_id,
                'quantity' => $validated['quantity'],
                'stock_before' => $before,
                'stock_after' => $after,
                'source_destination' => $validated['destination'],
                'user_id' => Auth::id(),
                'notes' => $validated['notes'],
            ]);
        });

        return back()->with('success', "Stok keluar sebanyak {$validated['quantity']} {$item->unit} berhasil dicatat.");
    }

    // Penyesuaian / Stock Opname
    public function adjustStock(Request $request, Item $item)
    {
        $validated = $request->validate([
            'actual_stock' => 'required|integer|min:0',
            'reason' => 'required|string',
        ]);

        DB::transaction(function() use ($item, $validated) {
            $before = $item->current_stock;
            $actual = (int)$validated['actual_stock'];
            $diff = $actual - $before;

            $item->update(['current_stock' => $actual]);

            StockMovement::create([
                'reference_no' => 'ADJ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'type' => 'adjustment',
                'item_id' => $item->id,
                'warehouse_id' => $item->warehouse_id,
                'quantity' => abs($diff),
                'stock_before' => $before,
                'stock_after' => $actual,
                'source_destination' => 'Stock Opname Fisik Gudang (' . ($diff >= 0 ? "+$diff" : "$diff") . ')',
                'user_id' => Auth::id(),
                'notes' => $validated['reason'],
            ]);
        });

        return back()->with('success', "Penyesuaian stok berhasil disimpan. Stok fisik sekarang: {$validated['actual_stock']} {$item->unit}.");
    }
}
