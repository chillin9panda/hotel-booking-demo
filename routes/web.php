<?php

use App\Http\Controllers\BookingBillingsController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingPaymentController;
use App\Http\Controllers\CEOController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

//Default dashboard
/* Route::get('/dashboard', function () { */
/*     return view('dashboard'); */
/* })->middleware(['auth', 'verified'])->name('dashboard'); */
/**/

Route::middleware('auth')->group(function () {
    //  System Level - ONLY Super and Sub Admins
    Route::middleware('role:Super Admin,Sub Admin')->prefix('system')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'system'])->name('system.dashboard');

        // Hotels
        Route::get('/hotels', function () {
            return view('system.hotels');
        })->name('system.hotels');
        Route::get('/hotels', [HotelController::class, 'index'])
            ->name('system.hotels');
        Route::get('/hotels/create', function () {
            return view('system.hotels-create');
        })->name('system.hotels.create');
        Route::get('/hotel', [HotelController::class, 'show'])
            ->name('system.hotel.show');
        Route::get('/system/hotels/create', [HotelController::class, 'create'])
            ->name('system.hotels.create');
        Route::post('/system/hotels/store', [HotelController::class, 'store'])
            ->name('system.hotels.store');

        // Users
        Route::get('/users', [UserController::class, 'index'])
            ->name('system.users');
        Route::get('/users/create', [UserController::class, 'create'])
            ->name('system.users.create');
        Route::post('/users/store', [UserController::class, 'store'])
            ->name('system.users.store');
        Route::get('/user', [UserController::class, 'show'])
            ->name('system.users.show');
        Route::post('/user/role/toggle', [UserController::class, 'toggleRoleStatus'])
            ->name('system.user.role.toggle');
        Route::post('/user/role/assign-bulk', [UserController::class, 'assignRoles'])
            ->name('system.user.role.assign-bulk');
    });

    //  Front Desk - ONLY Receptionists and Cashiers
    Route::middleware('role:Receptionist,Cashier')->prefix('front-desk')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'frontDesk'])->name('front-desk.dashboard');

        // Bookings
        Route::get('/bookings', [BookingController::class, 'frontDeskIndex'])
            ->name('front-desk.bookings');
        Route::get('/booking/create', [BookingController::class, 'create'])
            ->name('front-desk.booking-create');
        Route::get('/guest', [GuestController::class, 'show'])
            ->name('guest.show');
        Route::post('/booking/store', [BookingController::class, 'store'])
            ->name('front-desk.booking-store');

        // Guest
        Route::get('/guests', [GuestController::class, 'index'])
            ->name('front-desk.guests');
        Route::post('/guest/store', [GuestController::class, 'store'])
            ->name('front-desk.guest.store');
        Route::get('/guest', [GuestController::class, 'show'])
            ->name('front-desk.guest-details');

        // Rooms
        Route::get('/rooms', [RoomController::class, 'frontDeskIndex'])
            ->name('front-desk.rooms');

        // Billings
        Route::get('/billings', [BookingBillingsController::class, 'index'])
            ->name('front-desk.billings');
        Route::get('/billing', [BookingPaymentController::class, 'show'])
            ->name('front-desk.billing-details');
        Route::post('/payment/store', [BookingPaymentController::class, 'storePayment'])
            ->name('front-desk.payment.store');
    });

    //  Management - ONLY Managers
    Route::middleware('role:Manager')->prefix('management')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'management'])->name('management.dashboard');

        // Bookings
        Route::get('/bookings', function () {
            return view('management.bookings');
        })->name('management.bookings');

        // Rooms
        Route::get('/rooms', [RoomController::class, 'index'])
            ->name('management.rooms');
        Route::get('/rooms/create', [RoomController::class, 'create'])
            ->name('management.rooms-create');
        Route::get('/room', [RoomController::class, 'show'])
            ->name('management.room-details');
        Route::post('/rooms', [RoomController::class, 'store'])
            ->name('management.rooms.store');
        Route::post('/rooms/{room}/update-price', [RoomController::class, 'updatePrice'])
            ->name('management.rooms.update-price');
        Route::post('/rooms/{room}/update-status', [RoomController::class, 'updateStatus'])
            ->name('management.rooms.update-status');

        // Users
        Route::get('/management/user', [UserController::class, 'show'])
            ->name('management.user-details');

        //Room type
        Route::post('/room-types', [RoomTypeController::class, 'storeType'])
            ->name('management.room-types.store');
    });


    // Administration - ONLY Admin Role
    Route::middleware('role:Admin')->prefix('administration')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('administration.dashboard');
    });

    // CEO - ONLY CEO
    Route::middleware('role:CEO')->prefix('ceo')->group(function () {
        Route::get('/dashboard', [CEOController::class, 'index'])->name('ceo.dashboard');
        Route::post('/report/export', [CEOController::class, 'exportReport'])
            ->name('ceo.report.export');
    });

    // 6. Role Selection (No role middleware needed as it's the gateway)
    Route::get('/select-role', [DashboardController::class, 'roleSelection'])->name('role.selection');

    //Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
