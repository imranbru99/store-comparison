<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreComparisonSupply extends Model
{
    protected $table = 'b0066_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'preferred', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
