<?php

namespace App\Models;

use App\Enums\BillingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingBilling extends Model
{
    protected $fillable = [
        'reason',
        'booking',
        'total_amount',
        'pending_amount',
        'paid_amount',
        'status',
        'added_by',
        'hotel_id'
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'double',
            'pending_amount' => 'double',
            'paid_amount' => 'double',
            'status' => BillingStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function bookingData(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    // Booking payment
    public function bookingPayment(): HasMany
    {
        return $this->hasMany(BookingPayment::class, 'billing');
    }
}
