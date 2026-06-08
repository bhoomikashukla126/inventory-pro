<?php

use App\Http\Controllers\Auth\CentralAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureCentralAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/auth/callback', [CentralAuthController::class, 'callback'])->name('auth.callback');
Route::post('/logout', [CentralAuthController::class, 'logout'])->name('auth.logout');

Route::middleware(EnsureCentralAuthenticated::class)->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
});
