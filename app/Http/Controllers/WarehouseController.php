<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warehouse;
use App\Models\WarehouseZone;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::withCount('items', 'zones')->get();
        return view('warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        return view('warehouses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:warehouses,code',
            'name' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'phone' => 'nullable|string',
            'manager_name' => 'nullable|string',
            'capacity_m3' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        Warehouse::create($validated);

        return redirect()->route('warehouses.index')->with('success', 'Gudang baru berhasil ditambahkan.');
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load(['zones.items', 'items']);
        return view('warehouses.show', compact('warehouse'));
    }

    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:warehouses,code,' . $warehouse->id,
            'name' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'phone' => 'nullable|string',
            'manager_name' => 'nullable|string',
            'capacity_m3' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $warehouse->update($validated);

        return redirect()->route('warehouses.index')->with('success', 'Data gudang berhasil diperbarui.');
    }

    public function destroy(Warehouse $warehouse)
    {
        if ($warehouse->items()->count() > 0) {
            return back()->with('error', 'Gudang tidak dapat dihapus karena masih memiliki data stok barang.');
        }

        $warehouse->delete();
        return redirect()->route('warehouses.index')->with('success', 'Gudang berhasil dihapus.');
    }

    public function storeZone(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'zone_name' => 'required|string',
            'rack_code' => 'required|string',
            'category_stored' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $warehouse->zones()->create($validated);

        return redirect()->route('warehouses.show', $warehouse)->with('success', 'Zona/Rak baru berhasil ditambahkan.');
    }

    public function destroyZone(WarehouseZone $zone)
    {
        $warehouseId = $zone->warehouse_id;
        $zone->delete();
        return redirect()->route('warehouses.show', $warehouseId)->with('success', 'Zona/Rak berhasil dihapus.');
    }
}
