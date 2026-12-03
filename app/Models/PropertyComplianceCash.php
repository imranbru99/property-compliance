<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyComplianceCash extends Model
{
    protected $table = 'b0417_cash';

    protected $fillable = ['currency_code', 'late_fee', 'net_amount', 'paid_amount', 'method_name', 'chase_on'];

    protected $casts = ['late_fee' => 'decimal:2', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
