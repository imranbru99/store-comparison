<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreComparisonDiary extends Model
{
    protected $table = 'b0066_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'follow_up_on', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
