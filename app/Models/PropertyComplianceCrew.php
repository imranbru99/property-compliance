<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyComplianceCrew extends Model
{
    protected $table = 'b0417_crew';

    protected $fillable = ['phone_no', 'active_crew', 'skill_name', 'overtime_ok', 'badge_code', 'crew_note'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
