<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'password',
        'first_name',
        'last_name',
        'phone_number',
        'added_by',
        'is_system_active',
        'hotel_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_system_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    //Self referencing fk
    public function addedUsers(): HasMany
    {
        return $this->hasMany(User::class, 'added_by');
    }

    // Roles assigned to user
    public function assignedRoles(): HasMany
    {
        return $this->hasMany(AssignedRoles::class, 'user_id');
    }

    public function activeRoles(): hasMany
    {
        return $this->hasMany(AssignedRoles::class, 'user_id')
            ->where('is_active', true);
    }

    // Roles assigned by user
    public function rolesAssignedByUser(): HasMany
    {
        return $this->hasMany(AssignedRoles::class, 'assigned_by_id');
    }

    // Room added
    public function addedRooms(): HasMany
    {
        return $this->hasMany(Room::class, 'added_by_id');
    }

    // Room price change
    public function changedPrices(): HasMany
    {
        return $this->hasMany(RoomPriceChangeLog::class, 'changed_by');
    }

    // Room price change
    public function changedRoomStatus(): HasMany
    {
        return $this->hasMany(RoomStatusChangeLog::class, 'changed_by');
    }

    // Guests
    public function addedGuests(): HasMany
    {
        return $this->hasMany(Guest::class, 'added_by');
    }

    // Guest Docs
    public function addedGuestDocuments(): HasMany
    {
        return $this->hasMany(GuestDocument::class, 'added_by');
    }

    //Booking
    public function createdBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'created_by');
    }

    // Swap room
    public function swappedRoom(): HasMany
    {
        return $this->hasMany(RoomSwapRecord::class, 'swapped_by');
    }

    //Bank Account
    public function addedBankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class, 'added_by');
    }

    //Booking Billing
    public function addedBookingBillings(): HasMany
    {
        return $this->hasMany(BookingBilling::class, 'added_by');
    }

    // Booking Payment
    public function addedPayment(): HasMany
    {
        return $this->hasMany(BookingPayment::class, 'added_by');
    }

    //Hotel
    public function addedHotels(): HasMany
    {
        return $this->hasMany(Hotel::class, 'created_by');
    }

    //Hotel subscription
    public function addedHotelSubscription(): HasMany
    {
        return $this->hasMany(HotelSubscription::class, 'created_by');
    }

    //Approved Subscription Invoice
    public function approvedHotelInvoice(): HasMany
    {
        return $this->hasMany(HotelInvoice::class, 'approved_by');
    }

    public function hasRole($roles)
    {
        $roles = is_array($roles) ? $roles : [$roles];

        return $this->activeRoles()
            ->whereHas('role', function ($query) use ($roles) {
                $query->whereIn('name', $roles);
            })->exists();
    }
}
