<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyComplianceRecord extends Model
{
    protected $table = 'b0417_record';

    protected $fillable = ['property_code', 'address_line', 'listing_price', 'window_end', 'approved_flag', 'source_name'];

    protected $casts = ['listing_price' => 'decimal:2', 'window_end' => 'datetime', 'approved_flag' => 'boolean'];
}
