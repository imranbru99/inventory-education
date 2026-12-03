<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryEducationDiary extends Model
{
    protected $table = 'b0364_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'attachment_ref', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
