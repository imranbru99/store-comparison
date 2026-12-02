<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreComparisonCrew extends Model
{
    protected $table = 'b0066_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
