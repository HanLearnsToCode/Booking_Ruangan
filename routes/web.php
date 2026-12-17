<?php

use App\Http\Controllers\Peminjam\BookingController as PeminjamBookingController;
use App\Http\Controllers\Petugas\BookingController as PetugasBookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['id', 'en']), 404);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::get('/bookings', [PeminjamBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [PeminjamBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [PeminjamBookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [PeminjamBookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware(['auth', 'role:admin,petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/bookings', [PetugasBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/approve', [PetugasBookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject', [PetugasBookingController::class, 'reject'])->name('bookings.reject');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('buildings', BuildingController::class)->except('show');
    Route::resource('facilities', FacilityController::class)->except('show');
    Route::resource('rooms', RoomController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
});

require __DIR__.'/auth.php';