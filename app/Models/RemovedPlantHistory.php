<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemovedPlantHistory extends Model
{
    protected $table = 'removed_plants_history';
    
    protected $fillable = [
        'batch_number',
        'plant_type',
        'quantity',
        'stage',
        'removed_date'
    ];
    
    protected $casts = [
        'removed_date' => 'date',
        'quantity' => 'integer'
    ];
}

