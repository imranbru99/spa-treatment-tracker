<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaTreatmentTrackerSupply extends Model
{
    protected $table = 'b0726_supply';

    protected $fillable = ['item_name', 'next_delivery', 'contact_name', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date'];
}
