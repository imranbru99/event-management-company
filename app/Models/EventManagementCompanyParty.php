<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventManagementCompanyParty extends Model
{
    protected $table = 'b0844_party';

    protected $fillable = ['account_name', 'contact_name', 'money_amount', 'handler_name', 'window_start', 'source_name'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_start' => 'datetime'];
}
