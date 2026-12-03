<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventManagementCompanyCash extends Model
{
    protected $table = 'b0844_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'money_note', 'due_on', 'net_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
