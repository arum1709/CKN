<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'tracking_number',
        'service_type',
        'sender_name',
        'sender_phone',
        'sender_address',
        'sender_city',
        'receiver_name',
        'receiver_phone',
        'receiver_address',
        'receiver_city',
        'warehouse_origin_id',
        'warehouse_dest_id',
        'courier_id',
        'total_weight',
        'shipping_cost',
        'payment_status',
        'current_status',
        'recipient_signature_name',
        'delivered_at',
        'notes',
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
    ];

    public function originWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_origin_id');
    }

    public function destWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_dest_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ShipmentLog::class)->orderBy('created_at', 'asc');
    }

    public static function generateTrackingNumber(): string
    {
        return 'CKN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
    }
}
