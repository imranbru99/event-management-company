<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventManagementCompanyRecord extends Model
{
    protected $table = 'b0844_record';

    protected $fillable = ['job_title', 'booked_for', 'qty_done', 'window_start', 'condition_note', 'renewal_on'];

    protected $casts = ['booked_for' => 'datetime', 'window_start' => 'datetime', 'renewal_on' => 'date'];
}
