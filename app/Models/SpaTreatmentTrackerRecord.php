<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaTreatmentTrackerRecord extends Model
{
    protected $table = 'b0726_record';

    protected $fillable = ['service_name', 'stylist_name', 'opened_on', 'quantity_count', 'tax_amount', 'condition_note'];

    protected $casts = ['opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
