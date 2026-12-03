<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyComplianceDiary extends Model
{
    protected $table = 'b0417_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'cost_impact', 'public_flag', 'follow_up_on', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'follow_up_on' => 'date'];
}
