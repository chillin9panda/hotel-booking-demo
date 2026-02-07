<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $fillable = [
        'name',
        'is_deleted'
    ];

    protected function casts(): array
    {
        return [
            'is_deleted' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'type_id');
    }
}
