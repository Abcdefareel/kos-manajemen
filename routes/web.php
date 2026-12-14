<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SuperadminController as WebSuperadminController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantIdPhotoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/bookings')->middleware('auth');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/kos', [KosController::class, 'index'])->name('kos.index');
    Route::post('/kos/{kos}/activate', [KosController::class, 'activate'])->name('kos.activate');
    Route::middleware('role:admin')->group(function (): void {
        Route::get('/kos/create', [KosController::class, 'create'])->name('kos.create');
        Route::post('/kos', [KosController::class, 'store'])->name('kos.store');
    });
});

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function (): void {
    Route::get('/admins', [WebSuperadminController::class, 'admins'])->name('admins.index');
    Route::get('/kos', [WebSuperadminController::class, 'kos'])->name('kos.index');
    Route::patch('/admins/{user}/status', [WebSuperadminController::class, 'updateAdminStatus'])
        ->name('admins.status');
});

Route::middleware(['auth', 'role:admin,superadmin', 'active-kos'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/tenants/{tenant}/id-photo/preview', [TenantIdPhotoController::class, 'preview'])->name('tenants.id-photo.preview');
    Route::get('/tenants/{tenant}/id-photo', [TenantIdPhotoController::class, 'show'])->name('tenants.id-photo');
    Route::resource('rooms', RoomController::class)->except('show');
    Route::resource('tenants', TenantController::class)->except('show');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});
