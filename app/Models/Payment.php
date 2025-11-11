<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'reservation_code',
        'user_id',
        'payment_method',
        'gcash_name',
        'reference_number',
        'receipt_image_path',
        'reserved_plants',
        'pickup_reminders',
        'subtotal',
        'reservation_fee',
        'downpayment_amount',
        'total_amount',
        'remaining_balance',
        'status',
        'notes',
        'verified_at',
        'verified_by',
        'picked_up_at',
        'remaining_balance_paid_at',
        'completed_at',
        'completed_by'
    ];

    protected $casts = [
        'reserved_plants' => 'array',
        'pickup_reminders' => 'array',
        'subtotal' => 'decimal:2',
        'reservation_fee' => 'decimal:2',
        'downpayment_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'verified_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'remaining_balance_paid_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    /**
     * Get the user that made the payment
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who verified the payment
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is verified
     */
    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    public function isClaimed(): bool
    {
        return $this->status === 'claimed';
    }

    /**
     * Check if payment is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
