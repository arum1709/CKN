<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Item;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier', 'warehouse', 'creator')
            ->latest()
            ->paginate(15);

        return view('purchase_orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();
        $items = Item::where('status', 'active')->get();

        return view('purchase_orders.create', compact('suppliers', 'warehouses', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'expected_date' => 'nullable|date|after_or_equal:order_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity_ordered' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $poNumber = 'PO-CKN-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -4));
        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $totalAmount += $item['quantity_ordered'] * $item['unit_price'];
        }

        $po = PurchaseOrder::create([
            'po_number' => $poNumber,
            'supplier_id' => $validated['supplier_id'],
            'warehouse_id' => $validated['warehouse_id'],
            'order_date' => $validated['order_date'],
            'expected_date' => $validated['expected_date'],
            'status' => 'Dipesan',
            'total_amount' => $totalAmount,
            'notes' => $validated['notes'],
            'created_by' => Auth::id(),
        ]);

        foreach ($validated['items'] as $item) {
            $subtotal = $item['quantity_ordered'] * $item['unit_price'];
            $po->items()->create([
                'item_id' => $item['item_id'],
                'quantity_ordered' => $item['quantity_ordered'],
                'quantity_received' => 0,
                'unit_price' => $item['unit_price'],
                'subtotal' => $subtotal,
            ]);
        }

        return redirect()->route('purchase-orders.index')->with('success', "Purchase Order {$poNumber} berhasil dibuat.");
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'warehouse', 'creator', 'items.item']);
        return view('purchase_orders.show', compact('purchaseOrder'));
    }

    public function updateStatus(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'status' => 'required|in:Draft,Dipesan,Sebagian Diterima,Selesai,Dibatalkan',
        ]);

        $purchaseOrder->update(['status' => $validated['status']]);

        return back()->with('success', "Status Purchase Order berhasil diubah menjadi: {$validated['status']}.");
    }
}
