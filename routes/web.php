<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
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
        Route::get('/hotels', function () {
            return view('system.hotels');
        })->name('system.hotels');
        Route::get('/users', function () {
            return view('system.users');
        })->name('system.users');
    });

    //  Front Desk - ONLY Receptionists and Cashiers
    Route::middleware('role:Receptionist,Cashier')->prefix('front-desk')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'frontDesk'])->name('front-desk.dashboard');
    });

    //  Management - ONLY Managers
    Route::middleware('role:Manager')->prefix('management')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'management'])->name('management.dashboard');
    });

    // Administration - ONLY Admin Role
    Route::middleware('role:Admin')->prefix('administration')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('administration.dashboard');
    });

    // CEO - ONLY CEO
    Route::middleware('role:CEO')->prefix('ceo')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'ceo'])->name('ceo.dashboard');
    });

    // 6. Role Selection (No role middleware needed as it's the gateway)
    Route::get('/select-role', [DashboardController::class, 'roleSelection'])->name('role.selection');

    //Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
