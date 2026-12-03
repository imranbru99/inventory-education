<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryEducationRecord extends Model
{
    protected $table = 'b0364_record';

    protected $fillable = ['sku_code', 'bin_code', 'reorder_at', 'expiry_on', 'reference_code', 'location_name'];

    protected $casts = ['expiry_on' => 'date'];
}
