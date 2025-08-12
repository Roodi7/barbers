<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/book', [AppointmentController::class, 'index'])->name('appointments.create');
Route::get('/booking', [AppointmentController::class, 'booking'])->name('appointments.booking');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/available-slots', [AppointmentController::class, 'getAvailableSlots'])->name('getAppointments');

// Auth routes
require __DIR__.'/auth.php';

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    
    Route::resource('barbers', BarberController::class);
    Route::resource('services', ServiceController::class);
    
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{email}', [CustomerController::class, 'show'])->name('customers.show');
    
    Route::get('/appointments', [AppointmentController::class, 'adminIndex'])->name('appointments.index');
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::delete('/settings/gallery-image', [SettingsController::class, 'deleteGalleryImage'])->name('settings.delete-gallery-image');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
