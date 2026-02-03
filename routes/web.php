<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\AvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'index'])->name('booking.index');
Route::get('/reservar', [BookingController::class, 'index'])->name('booking.form');
Route::get('/disponibilidad', [BookingController::class, 'availableTimes'])->name('booking.times');
Route::post('/reservar', [BookingController::class, 'store'])->name('booking.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'can:manage-appointments'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')
    ->middleware(['auth', 'can:manage-appointments'])
    ->group(function () {
        Route::get('/disponibilidad', [AvailabilityController::class, 'index'])->name('admin.availability.index');
        Route::post('/disponibilidad', [AvailabilityController::class, 'update'])->name('admin.availability.update');
        Route::post('/disponibilidad/bloqueos', [AvailabilityController::class, 'storeBlock'])->name('admin.availability.blocks.store');
        Route::delete('/disponibilidad/bloqueos/{block}', [AvailabilityController::class, 'destroyBlock'])->name('admin.availability.blocks.destroy');
        Route::get('/citas', [AdminAppointmentController::class, 'upcoming'])->name('admin.appointments.upcoming');
        Route::get('/citas/actuales', [AdminAppointmentController::class, 'current'])->name('admin.appointments.current');
        Route::get('/citas/pasadas', [AdminAppointmentController::class, 'past'])->name('admin.appointments.past');
        Route::patch('/citas/{appointment}/cancelar', [AdminAppointmentController::class, 'cancel'])->name('admin.appointments.cancel');
        Route::patch('/citas/{appointment}/completar', [AdminAppointmentController::class, 'complete'])->name('admin.appointments.complete');
        Route::patch('/citas/{appointment}/reprogramar', [AdminAppointmentController::class, 'reschedule'])->name('admin.appointments.reschedule');
    });

require __DIR__.'/auth.php';
