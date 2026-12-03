<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryEducationSupply extends Model
{
    protected $table = 'b0364_supply';

    protected $fillable = ['tax_number', 'currency_code', 'pack_qty', 'lead_days', 'next_delivery', 'contract_until'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
