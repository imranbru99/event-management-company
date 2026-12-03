<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventManagementCompanySupply extends Model
{
    protected $table = 'b0844_supply';

    protected $fillable = ['contact_name', 'warehouse_name', 'supply_note', 'pack_qty', 'next_delivery', 'preferred'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
