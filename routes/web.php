<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // System Level (Super & Sub Admins)
    Route::get('/system/dashboard', [DashboardController::class, 'system'])->name('system.dashboard');

    // Front Desk (Receptionist & Cashier)
    Route::get('/front-desk/dashboard', [DashboardController::class, 'frontDesk'])
        ->name('front-desk.dashboard');

    // Management (Manager)
    Route::get('/management/dashboard', [DashboardController::class, 'management'])
        ->name('management.dashboard');

    // Administration (Admin Role)
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('administration.dashboard');

    // CEO
    Route::get('/ceo/dashboard', [DashboardController::class, 'ceo'])->name('ceo.dashboard');

    // Role Selection (For users with multiple conflicting roles)
    Route::get('/select-role', [DashboardController::class, 'roleSelection'])->name('role.selection');

    // Forced Password Change
    Route::get('/change-password', [DashboardController::class, 'showChangePassword'])
        ->name('password.change');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
