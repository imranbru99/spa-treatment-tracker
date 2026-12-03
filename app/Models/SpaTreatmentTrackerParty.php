<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaTreatmentTrackerParty extends Model
{
    protected $table = 'b0726_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'window_start', 'window_end', 'source_name'];

    protected $casts = ['opened_on' => 'date', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
