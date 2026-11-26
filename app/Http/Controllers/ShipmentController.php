<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\ShipmentLog;
use App\Models\Warehouse;
use App\Models\User;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with('originWarehouse', 'destWarehouse', 'courier');

        // Jika user adalah KURIR, otomatis hanya tampilkan paket tugas miliknya
        if (Auth::user()->role === 'kurir') {
            $query->where('courier_id', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('sender_name', 'like', "%{$search}%")
                  ->orWhere('receiver_name', 'like', "%{$search}%");
            });
        }

        $shipments = $query->latest()->paginate(15);
        $statuses = [
            'Menunggu Penjemputan',
            'Diterima di Gudang Asal',
            'Dalam Perjalanan Antar Gudang',
            'Tiba di Gudang Tujuan',
            'Sedang Diantar Kurir',
            'Terkirim',
            'Gagal / Retur'
        ];

        return view('shipments.index', compact('shipments', 'statuses'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('status', 'active')->get();
        $couriers = User::where('role', 'kurir')->where('status', 'active')->get();
        $generatedResi = Shipment::generateTrackingNumber();

        return view('shipments.create', compact('warehouses', 'couriers', 'generatedResi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tracking_number' => 'required|string|unique:shipments,tracking_number',
            'service_type' => 'required|in:Reguler,Express (Next Day),Kargo (Berat)',
            'sender_name' => 'required|string',
            'sender_phone' => 'required|string',
            'sender_address' => 'required|string',
            'sender_city' => 'required|string',
            'receiver_name' => 'required|string',
            'receiver_phone' => 'required|string',
            'receiver_address' => 'required|string',
            'receiver_city' => 'required|string',
            'warehouse_origin_id' => 'required|exists:warehouses,id',
            'warehouse_dest_id' => 'nullable|exists:warehouses,id',
            'courier_id' => 'nullable|exists:users,id',
            'total_weight' => 'required|numeric|min:0.1',
            'shipping_cost' => 'required|numeric|min:0',
            'payment_status' => 'required|in:Lunas,COD,Tagihan',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.weight' => 'required|numeric|min:0.1',
        ]);

        $shipment = DB::transaction(function() use ($validated) {
            $shipment = Shipment::create([
                'tracking_number' => $validated['tracking_number'],
                'service_type' => $validated['service_type'],
                'sender_name' => $validated['sender_name'],
                'sender_phone' => $validated['sender_phone'],
                'sender_address' => $validated['sender_address'],
                'sender_city' => $validated['sender_city'],
                'receiver_name' => $validated['receiver_name'],
                'receiver_phone' => $validated['receiver_phone'],
                'receiver_address' => $validated['receiver_address'],
                'receiver_city' => $validated['receiver_city'],
                'warehouse_origin_id' => $validated['warehouse_origin_id'],
                'warehouse_dest_id' => $validated['warehouse_dest_id'],
                'courier_id' => $validated['courier_id'],
                'total_weight' => $validated['total_weight'],
                'shipping_cost' => $validated['shipping_cost'],
                'payment_status' => $validated['payment_status'],
                'current_status' => 'Diterima di Gudang Asal',
                'notes' => $validated['notes'],
            ]);

            foreach ($validated['items'] as $item) {
                $shipment->items()->create($item);
            }

            // Log awal
            $originWarehouse = Warehouse::find($validated['warehouse_origin_id']);
            $shipment->logs()->create([
                'status' => 'Diterima di Gudang Asal',
                'location' => $originWarehouse ? $originWarehouse->name : 'Gudang Pengirim',
                'description' => 'Paket kiriman diterima dan surat jalan/resi resmi diterbitkan.',
                'recorded_by' => Auth::id(),
            ]);

            return $shipment;
        });

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Resi pengiriman {$shipment->tracking_number} berhasil dibuat.");
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['originWarehouse', 'destWarehouse', 'courier', 'items', 'logs.recordedBy']);
        $couriers = User::where('role', 'kurir')->where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();

        return view('shipments.show', compact('shipment', 'couriers', 'warehouses'));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => 'required|string',
            'location' => 'required|string',
            'description' => 'required|string',
            'courier_id' => 'nullable|exists:users,id',
            'recipient_signature_name' => 'nullable|string',
        ]);

        DB::transaction(function() use ($shipment, $validated) {
            $updateData = ['current_status' => $validated['status']];

            if ($request->filled('courier_id')) {
                $updateData['courier_id'] = $validated['courier_id'];
            }

            if ($validated['status'] === 'Terkirim') {
                $updateData['delivered_at'] = now();
                if ($request->filled('recipient_signature_name')) {
                    $updateData['recipient_signature_name'] = $validated['recipient_signature_name'];
                }
            }

            $shipment->update($updateData);

            $shipment->logs()->create([
                'status' => $validated['status'],
                'location' => $validated['location'],
                'description' => $validated['description'],
                'recorded_by' => Auth::id(),
            ]);
        });

        return back()->with('success', "Status pengiriman diperbarui menjadi: {$validated['status']}.");
    }

    // Cetak Surat Jalan & Resi
    public function print(Shipment $shipment)
    {
        $shipment->load(['originWarehouse', 'destWarehouse', 'courier', 'items']);
        return view('shipments.print', compact('shipment'));
    }
}
