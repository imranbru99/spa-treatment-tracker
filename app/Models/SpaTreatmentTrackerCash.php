<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaTreatmentTrackerCash extends Model
{
    protected $table = 'b0726_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'paid_amount', 'money_state', 'chase_on', 'late_fee'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
