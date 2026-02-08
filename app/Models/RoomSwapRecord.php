<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomSwapRecord extends Model
{
    protected $fillable = [
        'reason',
        'from',
        'to',
        'swapped_by',
        'booking',
        'hotel_id'
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function fromRoom(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'from');
    }

    public function toRoom(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'to');
    }

    public function swappedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'swapped_by');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
}
