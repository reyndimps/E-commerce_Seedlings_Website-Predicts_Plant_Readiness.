<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantProgress extends Model
{
    use HasFactory;

    protected $table = 'plant_progress';

    protected $fillable = [
        'plant_id',
        'record_date',
        'height',
        'fertilizer_type',
        'care_activities'
    ];

    protected $casts = [
        'record_date' => 'date',
        'height' => 'decimal:2',
        'care_activities' => 'array'
    ];

    /**
     * Get the plant that owns this progress record.
     */
    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }

    /**
     * Get the care activities as an array.
     */
    public function getCareActivitiesAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    /**
     * Set the care activities as JSON.
     */
    public function setCareActivitiesAttribute($value)
    {
        $this->attributes['care_activities'] = json_encode($value);
    }

    /**
     * Scope to get latest progress for a plant.
     */
    public function scopeLatest($query, $plantId)
    {
        return $query->where('plant_id', $plantId)
                    ->orderBy('record_date', 'desc')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * Scope to get progress within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('record_date', [$startDate, $endDate]);
    }

    /**
     * Get the health status color class.
     */
    public function getHealthStatusColorAttribute()
    {
        return match($this->health_status) {
            'Excellent' => 'text-green-600',
            'Good' => 'text-blue-600',
            'Fair' => 'text-yellow-600',
            'Poor' => 'text-orange-600',
            'Critical' => 'text-red-600',
            default => 'text-gray-600'
        };
    }
}
