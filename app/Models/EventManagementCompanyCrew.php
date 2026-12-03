<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventManagementCompanyCrew extends Model
{
    protected $table = 'b0844_crew';

    protected $fillable = ['station_name', 'review_on', 'language_name', 'hourly_rate', 'hired_on', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
