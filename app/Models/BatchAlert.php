<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'kind',
        'batch_number',
        'seed_type',
        'message',
    ];
}
