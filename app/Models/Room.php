<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    protected $fillable = [
        'name',
        'status',
        'price',
        'type_id',
        'added_by_id'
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


    public function type(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'type_id');
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by_id');
    }
}
