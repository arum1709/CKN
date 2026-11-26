<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class PublicTrackingController extends Controller
{
    public function index(Request $request)
    {
        $trackingNumber = $request->get('resi');
        $shipment = null;
        $error = null;

        if ($trackingNumber) {
            $shipment = Shipment::where('tracking_number', trim($trackingNumber))
                ->with(['originWarehouse', 'destWarehouse', 'courier', 'items', 'logs.recordedBy'])
                ->first();

            if (!$shipment) {
                $error = "Nomor resi '{$trackingNumber}' tidak ditemukan dalam sistem kami. Pastikan nomor resi ditulis dengan benar.";
            }
        }

        return view('public_tracking', compact('shipment', 'trackingNumber', 'error'));
    }
}
