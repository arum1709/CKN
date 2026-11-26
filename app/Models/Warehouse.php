<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    protected $fillable = [
        'code',
        'name',
        'city',
        'address',
        'phone',
        'manager_name',
        'capacity_m3',
        'status',
    ];

    public function zones(): HasMany
    {
        return $this->hasMany(WarehouseZone::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function outboundShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'warehouse_origin_id');
    }

    public function inboundShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'warehouse_dest_id');
    }
}
