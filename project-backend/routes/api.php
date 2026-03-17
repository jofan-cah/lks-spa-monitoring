<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Survey;
use App\Http\Controllers\Customer;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Unified login - backend yang tentukan role
Route::post('/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:10,1');

// Register customer
Route::post('/register', [CustomerAuthController::class, 'register'])
    ->middleware('throttle:5,1');

// Public - Daftar bantuan aktif
Route::get('/bantuan', [PublicController::class, 'bantuan']);

/*
|--------------------------------------------------------------------------
| Admin & Survey Routes (guard: sanctum / users table)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AdminAuthController::class, 'logout']);
    Route::get('/me', [AdminAuthController::class, 'me']);

    // Admin only
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [Admin\TicketingController::class, 'dashboard']);
        Route::apiResource('bantuan', Admin\BantuanController::class);
        Route::apiResource('users', Admin\UserController::class)->except(['show']);
        Route::get('customers', [Admin\CustomerController::class, 'index']);
        Route::get('customers/{id}', [Admin\CustomerController::class, 'show']);
        Route::put('customers/{id}/verifikasi', [Admin\CustomerController::class, 'verifikasi']);
        Route::get('ticketings', [Admin\TicketingController::class, 'index']);
        Route::get('ticketings/{id}', [Admin\TicketingController::class, 'show']);
        Route::put('ticketings/{id}/approve', [Admin\TicketingController::class, 'approve']);
        Route::put('ticketings/{id}/reject', [Admin\TicketingController::class, 'reject']);
        Route::put('ticketings/{id}/assign-surveyor', [Admin\TicketingController::class, 'assignSurveyor']);
    });

    // Survey only
    Route::middleware('role:survey')->prefix('survey')->group(function () {
        Route::get('ticketings', [Survey\TicketingController::class, 'index']);
        Route::get('ticketings/{id}', [Survey\TicketingController::class, 'show']);
        Route::post('ticketings/{id}', [Survey\TicketingController::class, 'update']);
    });
});

/*
|--------------------------------------------------------------------------
| Customer Routes (guard: customer)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:customer')->prefix('customer')->group(function () {

    Route::post('/logout', [CustomerAuthController::class, 'logout']);
    Route::get('/me', [CustomerAuthController::class, 'me']);

    Route::get('/profile', [Customer\ProfileController::class, 'show']);
    Route::post('/profile', [Customer\ProfileController::class, 'update']);

    Route::get('/umkm', [Customer\UmkmController::class, 'index']);
    Route::post('/umkm', [Customer\UmkmController::class, 'store']);
    Route::post('/umkm/{id}', [Customer\UmkmController::class, 'update']);

    Route::get('/ticketings', [Customer\TicketingController::class, 'index']);
    Route::post('/ticketings', [Customer\TicketingController::class, 'store']);
    Route::get('/ticketings/preview', [Customer\TicketingController::class, 'preview']);
    Route::get('/ticketings/{id}', [Customer\TicketingController::class, 'show']);
    Route::get('/ticketings/{id}/cicilan', [Customer\CicilanController::class, 'jadwal']);
});
