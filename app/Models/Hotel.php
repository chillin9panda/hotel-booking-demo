<?php

namespace App\Models;

use App\Enums\HotelStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'address',
        'email',
        'phone_number',
        'time_zone',
        'logo_url',
        'status',
        'created_by'
    ];

    protected function casts(): array
    {
        return [
            'status' => HotelStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    //Hotel subscription
    public function subscriptions(): HasMany
    {
        return $this->hasMany(HotelSubscription::class, 'hotel_id');
    }

    //Hotel Invoice
    public function invoices(): HasMany
    {
        return $this->hasMany(HotelInvoice::class, 'hotel_id');
    }

    //Users
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'hotel_id');
    }

    //Assigned Role
    public function assignedRoles(): HasMany
    {
        return $this->hasMany(AssignedRoles::class, 'hotel_id');
    }

    //Room
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'hotel_id');
    }

    //Room Type
    public function roomType(): HasMany
    {
        return $this->hasMany(RoomType::class, 'hotel_id');
    }

    //Room Status log
    public function roomStatusLog(): HasMany
    {
        return $this->hasMany(RoomStatusChangeLog::class, 'hotel_id');
    }

    //Room Status log
    public function roomPriceLog(): HasMany
    {
        return $this->hasMany(RoomPriceChangeLog::class, 'hotel_id');
    }

    //guest document
    public function guestDocument(): HasMany
    {
        return $this->hasMany(GuestDocument::class, 'hotel_id');
    }

    //Guest
    public function guest(): HasMany
    {
        return $this->hasMany(Guest::class, 'hotel_id');
    }

    //Booking
    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'hotel_id');
    }

    // RoomSwap
    public function roomSwap(): HasMany
    {
        return $this->hasMany(RoomSwapRecord::class, 'hotel_id');
    }

    // Booking Billing
    public function bookingBilling(): HasMany
    {
        return $this->hasMany(BookingBilling::class, 'hotel_id');
    }

    // Booking Payment
    public function bookingPayment(): HasMany
    {
        return $this->hasMany(BookingPayment::class, 'hotel_id');
    }

    // Bank Account
    public function bankAccount(): HasMany
    {
        return $this->hasMany(BankAccount::class, 'hotel_id');
    }
}
