<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreComparisonCash extends Model
{
    protected $table = 'b0066_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'chase_on', 'receipt_sent', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
