<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyComplianceParty extends Model
{
    protected $table = 'b0417_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'channel_name', 'quantity_count', 'source_name'];

    protected $casts = ['since_on' => 'date'];
}
