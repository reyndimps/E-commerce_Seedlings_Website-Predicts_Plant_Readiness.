<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'batch_number',
        'plant_id',
        'seed_type',
        'plant_type',
        'age_weeks',
        'avg_height_in',
        'stage_description',
        'soil_type',
        'fertilizer',
        'ready_to_sell',
        'readiness_status',
        'recommendation',
        'estimated_days_until_ready'
    ];

    protected $casts = [
        'age_weeks' => 'decimal:2',
        'avg_height_in' => 'decimal:2',
        'ready_to_sell' => 'boolean',
        'estimated_days_until_ready' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = [
        'formatted_created_at',
        'days_since_prediction',
        'status_badge_class'
    ];

    /**
     * Relationship with User model
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Plant model (if plant_id is provided)
     */
    public function plant()
    {
        return $this->belongsTo(Plant::class, 'plant_id');
    }

    /**
     * Get plants by batch number (if batch_number is provided)
     */
    public function batchPlants()
    {
        return $this->hasMany(Plant::class, 'batch_number', 'batch_number');
    }

    /**
     * Scope for ready to sell predictions
     */
    public function scopeReadyToSell($query)
    {
        return $query->where('ready_to_sell', true);
    }

    /**
     * Scope for not ready predictions
     */
    public function scopeNotReady($query)
    {
        return $query->where('ready_to_sell', false);
    }

    /**
     * Scope for recent predictions (last 30 days)
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for predictions by seed type
     */
    public function scopeBySeedType($query, $seedType)
    {
        return $query->where('seed_type', $seedType);
    }

    /**
     * Scope for predictions by batch
     */
    public function scopeByBatch($query, $batchNumber)
    {
        return $query->where('batch_number', $batchNumber);
    }

    /**
     * Scope for user's predictions (excluding anonymous)
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for anonymous predictions
     */
    public function scopeAnonymous($query)
    {
        return $query->whereNull('user_id');
    }

    /**
     * Get formatted creation date
     */
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at ? $this->created_at->format('M j, Y g:i A') : 'N/A';
    }

    /**
     * Get days since prediction was made
     */
    public function getDaysSincePredictionAttribute()
    {
        return $this->created_at ? $this->created_at->diffInDays(now()) : 0;
    }

    /**
     * Get CSS class for status badge
     */
    public function getStatusBadgeClassAttribute()
    {
        return $this->ready_to_sell ? 'status-ready' : 'status-not-ready';
    }

    /**
     * Get human-readable readiness status
     */
    public function getReadinessDisplayAttribute()
    {
        return $this->ready_to_sell ? 'Ready to Sell' : 'Not Ready';
    }

    /**
     * Get confidence level description
     */
    public function getConfidenceLevelAttribute()
    {
        $confidence = $this->confidence ?? 0;
        
        if ($confidence >= 90) return 'Very High';
        if ($confidence >= 75) return 'High';
        if ($confidence >= 60) return 'Medium';
        if ($confidence >= 40) return 'Low';
        return 'Very Low';
    }

    /**
     * Get estimated ready date
     */
    public function getEstimatedReadyDateAttribute()
    {
        if (!$this->estimated_days_until_ready || $this->ready_to_sell) {
            return null;
        }
        
        return $this->created_at->addDays($this->estimated_days_until_ready);
    }

    /**
     * Get formatted estimated ready date
     */
    public function getFormattedEstimatedReadyDateAttribute()
    {
        $readyDate = $this->estimated_ready_date;
        return $readyDate ? $readyDate->format('M j, Y') : 'Already Ready';
    }

    /**
     * Check if prediction belongs to a specific user
     */
    public function belongsToUser($userId)
    {
        return $this->user_id === $userId;
    }

    /**
     * Check if prediction is anonymous
     */
    public function isAnonymous()
    {
        return $this->user_id === null;
    }

    /**
     * Check if prediction is recent (within last 7 days)
     */
    public function isRecent()
    {
        return $this->created_at && $this->created_at->diffInDays(now()) <= 7;
    }

    /**
     * Get plant type display name
     */
    public function getPlantTypeDisplayAttribute()
    {
        return $this->seed_type ?? 'Unknown';
    }

    /**
     * Get batch display name
     */
    public function getBatchDisplayAttribute()
    {
        return $this->batch_number ?? 'N/A';
    }

    /**
     * Get height in centimeters (converted from inches)
     */
    public function getHeightCmAttribute()
    {
        return $this->avg_height_in ? round($this->avg_height_in * 2.54, 2) : 0;
    }

    /**
     * Get formatted height display
     */
    public function getFormattedHeightAttribute()
    {
        $heightIn = $this->avg_height_in ?? 0;
        $heightCm = $this->height_cm;
        return "{$heightIn}\" ({$heightCm} cm)";
    }

    /**
     * Static method to get prediction statistics
     */
    public static function getStatistics($userId = null)
    {
        $query = self::query();
        
        if ($userId) {
            $query->where('user_id', $userId);
        }

        $total = $query->count();
        $ready = $query->where('ready_to_sell', true)->count();
        $notReady = $total - $ready;
        $thisWeek = $query->where('created_at', '>=', now()->startOfWeek())->count();

        return [
            'total' => $total,
            'ready' => $ready,
            'not_ready' => $notReady,
            'this_week' => $thisWeek,
            'ready_percentage' => $total > 0 ? round(($ready / $total) * 100, 1) : 0
        ];
    }

    /**
     * Static method to get recent predictions with pagination
     */
    public static function getRecentPredictions($userId = null, $limit = 20)
    {
        $query = self::with('user')
                    ->orderBy('created_at', 'desc');
        
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            // For anonymous users, show only anonymous predictions
            $query->whereNull('user_id');
        }

        return $query->paginate($limit);
    }

    /**
     * Static method to get predictions by plant type
     */
    public static function getByPlantType($seedType, $userId = null)
    {
        $query = self::where('seed_type', $seedType)
                    ->orderBy('created_at', 'desc');
        
        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }
}
