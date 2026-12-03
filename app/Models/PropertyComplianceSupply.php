<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyComplianceSupply extends Model
{
    protected $table = 'b0417_supply';

    protected $fillable = ['currency_code', 'lead_days', 'next_delivery', 'preferred', 'quality_ok', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
