<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryEducationCrew extends Model
{
    protected $table = 'b0364_crew';

    protected $fillable = ['phone_no', 'station_name', 'skill_name', 'crew_note', 'emergency_name', 'hourly_rate'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
