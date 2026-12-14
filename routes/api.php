<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\SuperadminController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\TenantIdPhotoController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('auth.login');

    Route::prefix('superadmin')->name('superadmin.')->middleware([
        'auth:sanctum',
        'role:superadmin',
        'superadmin-ability',
    ])->group(function (): void {
        Route::get('/admins', [SuperadminController::class, 'admins'])->name('admins.index');
        Route::get('/kos', [SuperadminController::class, 'kos'])->name('kos.index');
        Route::patch('/admins/{user}/status', [SuperadminController::class, 'updateAdminStatus'])
            ->name('admins.status');
    });

    Route::middleware(['auth:sanctum', 'role:admin,superadmin', 'active-kos'])->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        Route::apiResource('rooms', RoomController::class);
        Route::apiResource('tenants', TenantController::class);
        Route::get('/tenants/{tenant}/id-photo', [TenantIdPhotoController::class, 'preview'])
            ->name('tenants.id-photo');
        Route::post('/tenants/{tenant}/id-photo', [TenantController::class, 'uploadPhoto'])
            ->name('tenants.id-photo.upload');

        Route::apiResource('bookings', BookingController::class)->except('destroy');
        Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
            ->name('bookings.cancel');
    });
});
