<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaTreatmentTrackerDiary extends Model
{
    protected $table = 'b0726_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'public_flag', 'next_step', 'happened_on', 'severity'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
