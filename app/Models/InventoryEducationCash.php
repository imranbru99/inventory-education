<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryEducationCash extends Model
{
    protected $table = 'b0364_cash';

    protected $fillable = ['reference_code', 'chase_on', 'due_on', 'net_amount', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
