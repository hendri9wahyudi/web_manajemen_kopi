<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriMenuController;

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

    // Staff, kepala, owner bisa melihat daftar kategori
    Route::get('/kategori-menu', [KategoriMenuController::class, 'index'])
        ->middleware('role:staff,kepala,owner')
        ->name('kategori-menu.index');

    // Hanya kepala & owner yang bisa CRUD
    Route::get('/kategori-menu/create', [KategoriMenuController::class, 'create'])
        ->middleware('role:kepala,owner')
        ->name('kategori-menu.create');

    Route::post('/kategori-menu', [KategoriMenuController::class, 'store'])
        ->middleware('role:kepala,owner')
        ->name('kategori-menu.store');

    Route::get('/kategori-menu/{id}/edit', [KategoriMenuController::class, 'edit'])
        ->middleware('role:kepala,owner')
        ->name('kategori-menu.edit');

    Route::put('/kategori-menu/{id}', [KategoriMenuController::class, 'update'])
        ->middleware('role:kepala,owner')
        ->name('kategori-menu.update');

    Route::delete('/kategori-menu/{id}', [KategoriMenuController::class, 'destroy'])
        ->middleware('role:kepala,owner')
        ->name('kategori-menu.destroy');
});