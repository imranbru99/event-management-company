<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventManagementCompanyDiary extends Model
{
    protected $table = 'b0844_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'attachment_ref', 'cost_impact', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
