<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Plant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'seed_type',
        'varieties',
        'price',
        'stock',
        'display_stock',
        'image',
        'status',
        'date_planted',
        'batch_number',
        'expected_date',
        'soil_type',
        'plants_sold',
        'plants_rejected',
        'plants_dead',
        'description'
    ];

    // Include helpful computed attributes in serialized output (API/JSON)
    protected $appends = ['reservation_label', 'image_url'];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();

        // Automatically calculate display_stock and buffer_stock when creating or updating
        static::creating(function ($plant) {
            if (isset($plant->stock)) {
                $plant->calculateStockDistribution();
            }
        });

        static::updating(function ($plant) {
            if ($plant->isDirty('stock')) {
                $plant->calculateStockDistribution();
            }
        });
    }

    /**
     * Calculate display_stock based on current stock
     * Display stock = 95% of total stock (available for browsing/reservation)
     */
    public function calculateStockDistribution()
    {
        if ($this->stock > 0) {
            $this->display_stock = floor($this->stock * 0.95);
        } else {
            $this->display_stock = 0;
        }
    }

    /**
     * Get the available stock for display (95% of total stock)
     */
    public function getAvailableStockAttribute()
    {
        return $this->display_stock;
    }

    /**
     * Computed label to show above stock quantity when no display stock remains.
     * Returns "For reservation only" when display_stock is 0, otherwise empty string.
     */
    public function getReservationLabelAttribute(): string
    {
        return ((int) ($this->display_stock ?? 0)) === 0 ? 'For reservation only' : '';
    }


    /**
     * Check if plant has enough stock for reservation
     */
    public function canReserve($quantity = 1)
    {
        return $this->display_stock >= $quantity;
    }

    /**
     * Reserve stock (deduct from both stock and display_stock)
     */
    public function reserveStock($quantity)
    {
        if ($this->canReserve($quantity)) {
            // Deduct from total stock
            $this->stock -= $quantity;
            
            // Deduct from display_stock
            $this->display_stock -= $quantity;
            
            // Ensure both don't go below 0
            $this->stock = max(0, $this->stock);
            $this->display_stock = max(0, $this->display_stock);
            
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Release reserved stock (add back to both stock and display_stock)
     */
    public function releaseStock($quantity)
    {
        // Add back to total stock
        $this->stock += $quantity;
        
        // Add back to display_stock
        $this->display_stock += $quantity;
        
        // Ensure display_stock doesn't exceed 95% of total stock
        $maxDisplayStock = floor($this->stock * 0.95);
        if ($this->display_stock > $maxDisplayStock) {
            $this->display_stock = $maxDisplayStock;
        }
        
        $this->save();
    }

    public function getStatusTextAttribute()
    {
        if ($this->stock === 0) return 'Out of Stock';
        if ($this->stock <= 10) return 'Limited Stock';
        return 'Available';
    }

    public function predictions()
    {
        return $this->hasMany(Prediction::class, 'seed_type', 'seed_type');
    }

    public function growingConditions()
    {
        return $this->hasOne(PlantGrowingCondition::class);
    }

    public function plantProgress()
    {
        return $this->hasMany(PlantProgress::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function getImageUrlAttribute()
    {
        $path = $this->image ? ltrim($this->image, '/') : null;
        if (!$path) {
            return null;
        }

        // Already an absolute URL
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        // Public assets placed in /public/images
        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        // Files stored in storage/app/public (requires storage:link)
        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        // Last resort: return a direct asset path
        return asset($path);
    }

    public static function generateBatchNumber($seedType)
    {
        // Get first 3 consonants from seed type
        $consonants = preg_replace('/[aeiou]/i', '', $seedType);
        $consonants = substr($consonants, 0, 3);
        
        // If less than 3 consonants, pad with first letter
        if (strlen($consonants) < 3) {
            $consonants = strtoupper(substr($seedType, 0, 3));
        }
        
        $consonants = strtoupper($consonants);
        
        // Get the next batch number for this seed type
        $lastBatch = self::where('seed_type', $seedType)
            ->whereNotNull('batch_number')
            ->orderBy('batch_number', 'desc')
            ->first();
        
        if ($lastBatch && preg_match('/^' . preg_quote($consonants) . '(\d+)$/', $lastBatch->batch_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }
        
        // Format with 2 digits minimum, but allow more if needed
        return $consonants . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }
} 