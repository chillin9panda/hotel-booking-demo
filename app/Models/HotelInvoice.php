<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelInvoice extends Model
{
    protected $fillable = [
        'hotel_id',
        'amount_due',
        'due_date',
        'is_paid',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'amount_due' => 'double',
            'due_date' => 'date',
            'is_paid' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function ApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
