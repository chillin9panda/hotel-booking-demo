<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomPriceChangeLog extends Model
{
    protected $fillable = [
        'reason',
        'from',
        'to',
        'changed_by',
        'for_room',
        'hotel_id'
    ];

    protected function casts(): array
    {
        return [
            'from' => 'double',
            'to' => 'double',
            'is_deleted' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function forRoom(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'for_room');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
}
