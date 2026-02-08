<?php

namespace App\Models;

use App\Enums\HotelBillingCycle;
use App\Enums\HotelSubscriptionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelSubscription extends Model
{
    protected $fillable = [
        'hotel_id',
        'amount_per_cycle',
        'billing_cycle',
        'billing_cycle_unit',
        'next_billing',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount_per_cycle' => 'double',
            'billing_cycle' => HotelBillingCycle::class,
            'billing_cycle_unit' => 'integer',
            'next_billing' => 'date',
            'status' => HotelSubscriptionStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
