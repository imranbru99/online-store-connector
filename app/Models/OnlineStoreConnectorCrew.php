<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineStoreConnectorCrew extends Model
{
    protected $table = 'b0040_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hired_on', 'hours_week', 'active_crew'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
