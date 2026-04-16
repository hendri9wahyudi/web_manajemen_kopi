<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:staff,kepala,owner')
        ->name('dashboard');

    Route::get('/owner-only', function () {
        return 'Halaman owner';
    })->middleware('role:owner');

    Route::get('/kepala-owner', function () {
        return 'Halaman kepala dan owner';
    })->middleware('role:kepala,owner');
});