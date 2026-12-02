<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\MechanicBookingController;
use App\Models\Service;

Route::get('/', function () {
    $services = Service::where('is_active', true)
        ->orderBy('price')
        ->get();

    return view('welcome', [
        'services' => $services,
    ]);
});

Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.bookings.index');
    }

    if ($user->role === 'mechanic') {
        return redirect()->route('mechanic.bookings.index');
    }

    return redirect()->route('bookings.create');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/booking', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
    Route::post('/services', [AdminBookingController::class, 'storeService'])->name('services.store');
});

Route::middleware(['auth', 'role:mechanic'])->prefix('mechanic')->name('mechanic.')->group(function () {
    Route::get('/bookings', [MechanicBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [MechanicBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
});

require __DIR__ . '/auth.php';
