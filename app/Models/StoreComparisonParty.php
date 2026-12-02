<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreComparisonParty extends Model
{
    protected $table = 'b0066_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'owner_name', 'balance_due'];

    protected $casts = ['last_visit_on' => 'date', 'balance_due' => 'decimal:2'];
}
