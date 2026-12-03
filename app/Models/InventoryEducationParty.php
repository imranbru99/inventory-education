<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryEducationParty extends Model
{
    protected $table = 'b0364_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'handler_name', 'window_end'];

    protected $casts = ['enrolled_on' => 'date', 'window_end' => 'datetime'];
}
