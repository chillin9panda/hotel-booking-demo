<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'name',
        'status',
        'price',
        'type_id',
        'added_by_id',
        'hotel_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => RoomStatus::class,
            'price' => 'double',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }


    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'type_id');
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function priceChangeLogs(): HasMany
    {
        return $this->hasMany(RoomPriceChangeLog::class, 'for_room');
    }

    public function statusChangeLogs(): HasMany
    {
        return $this->hasMany(RoomStatusChangeLog::class, 'for_room');
    }

    //Room swap
    public function swapFrom(): HasMany
    {
        return $this->hasMany(RoomSwapRecord::class, 'from');
    }

    public function swapTo(): HasMany
    {
        return $this->hasMany(RoomSwapRecord::class, 'to');
    }
}
