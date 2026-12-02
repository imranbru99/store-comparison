<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreComparisonRecord extends Model
{
    protected $table = 'b0066_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'handler_name', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
