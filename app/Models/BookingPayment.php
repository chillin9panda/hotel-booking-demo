<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingPayment extends Model
{
    protected $fillable = [
        'billing', // fk
        'method',
        'amount',
        'account',  // fk
        'is_complete',
        'transaction_id',
        'added_by',  // fk
        'hotel_id'
    ];

    protected function casts(): array
    {
        return [
            'method' => PaymentMethod::class,
            'amount' => 'double',
            'is_complete' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function paidBankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'account');
    }

    public function billing(): BelongsTo
    {
        return $this->belongsTo(BookingBilling::class, 'billing');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
}
