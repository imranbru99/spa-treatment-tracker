<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaTreatmentTrackerCrew extends Model
{
    protected $table = 'b0726_crew';

    protected $fillable = ['role_title', 'hired_on', 'station_name', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
