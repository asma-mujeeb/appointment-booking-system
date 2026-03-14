<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SlotController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', fn() => view('welcome'))->name('home');

// Auth routes (provided by Breeze)
require __DIR__.'/auth.php';

// General authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'provider' => redirect()->route('provider.dashboard'),
            default    => redirect()->route('customer.dashboard'),
        };
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Admin ──────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard',             [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',                 [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}',       [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::get('/providers',             [AdminController::class, 'providers'])->name('providers');
    Route::post('/providers/{provider}/approve', [AdminController::class, 'approveProvider'])->name('providers.approve');
    Route::post('/providers/{provider}/reject',  [AdminController::class, 'rejectProvider'])->name('providers.reject');
    Route::get('/appointments',          [AdminController::class, 'appointments'])->name('appointments');
});

// ─── Provider ────────────────────────────────────────────────────────────────
Route::prefix('provider')->name('provider.')->middleware(['auth', 'provider'])->group(function () {
    Route::get('/dashboard',              [ProviderController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile',                [ProviderController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile',               [ProviderController::class, 'updateProfile'])->name('profile.update');

    // Availability
    Route::get('/availability',           [ProviderController::class, 'availability'])->name('availability');
    Route::post('/availability',          [ProviderController::class, 'storeSlot'])->name('availability.store');
    Route::delete('/availability/{slot}', [ProviderController::class, 'deleteSlot'])->name('availability.delete');

    // Services
    Route::get('/services',               [ProviderController::class, 'services'])->name('services');
    Route::post('/services',              [ProviderController::class, 'storeService'])->name('services.store');
    Route::delete('/services/{service}',  [ProviderController::class, 'deleteService'])->name('services.delete');

    // Appointments
    Route::get('/appointments',           [ProviderController::class, 'appointments'])->name('appointments');
    Route::post('/appointments/{appointment}/approve', [AppointmentController::class, 'approve'])->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject',  [AppointmentController::class, 'reject'])->name('appointments.reject');
    Route::post('/appointments/{appointment}/cancel',  [AppointmentController::class, 'cancel'])->name('appointments.cancel');
});

// ─── Customer ─────────────────────────────────────────────────────────────────
Route::prefix('customer')->name('customer.')->middleware(['auth', 'customer'])->group(function () {
    Route::get('/dashboard',                [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/browse',                   [CustomerController::class, 'browse'])->name('browse');
    Route::get('/providers/{provider}',     [CustomerController::class, 'showProvider'])->name('provider.show');
    Route::get('/history',                  [CustomerController::class, 'history'])->name('history');

    // Booking actions
    Route::post('/appointments',            [AppointmentController::class, 'store'])->name('appointments.store');
    Route::post('/appointments/{appointment}/cancel',     [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
    Route::get('/appointments/{appointment}/ics',         [AppointmentController::class, 'downloadIcs'])->name('appointments.ics');

    // Reviews
    Route::post('/appointments/{appointment}/review', [ReviewController::class, 'store'])->name('appointments.review.store');
    Route::put('/reviews/{review}',                   [ReviewController::class, 'update'])->name('reviews.update');
});

// ─── API (slot picker AJAX) ───────────────────────────────────────────────────
Route::prefix('api')->name('api.')->middleware('auth')->group(function () {
    Route::get('/slots',       [SlotController::class, 'getAvailable'])->name('slots');
    Route::get('/slots/month', [SlotController::class, 'getMonthSlots'])->name('slots.month');
});
