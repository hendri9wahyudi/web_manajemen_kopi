<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriMenuController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ResepMenuController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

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
    
// Staff, kepala, owner bisa melihat daftar menu
Route::get('/menu', [MenuController::class, 'index'])
    ->middleware('role:staff,kepala,owner')
    ->name('menu.index');

// Hanya kepala & owner yang bisa CRUD
Route::get('/menu/create', [MenuController::class, 'create'])
    ->middleware('role:kepala,owner')
    ->name('menu.create');

Route::post('/menu', [MenuController::class, 'store'])
    ->middleware('role:kepala,owner')
    ->name('menu.store');

Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])
    ->middleware('role:kepala,owner')
    ->name('menu.edit');

Route::put('/menu/{id}', [MenuController::class, 'update'])
    ->middleware('role:kepala,owner')
    ->name('menu.update');

Route::delete('/menu/{id}', [MenuController::class, 'destroy'])
    ->middleware('role:kepala,owner')
    ->name('menu.destroy');

// Staff, kepala, owner bisa melihat daftar bahan baku
Route::get('/bahan-baku', [BahanBakuController::class, 'index'])
    ->middleware('role:staff,kepala,owner')
    ->name('bahan-baku.index');

// Hanya kepala & owner yang bisa CRUD
Route::get('/bahan-baku/create', [BahanBakuController::class, 'create'])
    ->middleware('role:kepala,owner')
    ->name('bahan-baku.create');

Route::post('/bahan-baku', [BahanBakuController::class, 'store'])
    ->middleware('role:kepala,owner')
    ->name('bahan-baku.store');

Route::get('/bahan-baku/{id}/edit', [BahanBakuController::class, 'edit'])
    ->middleware('role:kepala,owner')
    ->name('bahan-baku.edit');

Route::put('/bahan-baku/{id}', [BahanBakuController::class, 'update'])
    ->middleware('role:kepala,owner')
    ->name('bahan-baku.update');

Route::delete('/bahan-baku/{id}', [BahanBakuController::class, 'destroy'])
    ->middleware('role:kepala,owner')
    ->name('bahan-baku.destroy');// Staff, kepala, owner bisa melihat daftar bahan baku

// Staff, kepala, owner bisa melihat daftar supplier
Route::get('/supplier', [SupplierController::class, 'index'])
    ->middleware('role:staff,kepala,owner')
    ->name('supplier.index');

// Hanya kepala & owner yang bisa CRUD
Route::get('/supplier/create', [SupplierController::class, 'create'])
    ->middleware('role:kepala,owner')
    ->name('supplier.create');

Route::post('/supplier', [SupplierController::class, 'store'])
    ->middleware('role:kepala,owner')
    ->name('supplier.store');

Route::get('/supplier/{id}/edit', [SupplierController::class, 'edit'])
    ->middleware('role:kepala,owner')
    ->name('supplier.edit');

Route::put('/supplier/{id}', [SupplierController::class, 'update'])
    ->middleware('role:kepala,owner')
    ->name('supplier.update');

Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])
    ->middleware('role:kepala,owner')
    ->name('supplier.destroy');

// Staff, kepala, owner bisa melihat daftar pembelian
Route::get('/pembelian', [PembelianController::class, 'index'])
    ->middleware('role:staff,kepala,owner')
    ->name('pembelian.index');

// Hanya kepala & owner yang bisa CRUD
Route::get('/pembelian/create', [PembelianController::class, 'create'])
    ->middleware('role:kepala,owner')
    ->name('pembelian.create');

Route::post('/pembelian', [PembelianController::class, 'store'])
    ->middleware('role:kepala,owner')
    ->name('pembelian.store');

Route::get('/pembelian/{id}/edit', [PembelianController::class, 'edit'])
    ->middleware('role:kepala,owner')
    ->name('pembelian.edit');

Route::put('/pembelian/{id}', [PembelianController::class, 'update'])
    ->middleware('role:kepala,owner')
    ->name('pembelian.update');

Route::delete('/pembelian/{id}', [PembelianController::class, 'destroy'])
    ->middleware('role:kepala,owner')
    ->name('pembelian.destroy');

// Semua role bisa melihat daftar penjualan
Route::get('/penjualan', [PenjualanController::class, 'index'])
    ->middleware('role:staff,kepala,owner')
    ->name('penjualan.index');

// Staff dan kepala bisa CRUD
Route::get('/penjualan/create', [PenjualanController::class, 'create'])
    ->middleware('role:staff,kepala')
    ->name('penjualan.create');

Route::post('/penjualan', [PenjualanController::class, 'store'])
    ->middleware('role:staff,kepala')
    ->name('penjualan.store');

Route::get('/penjualan/{id}/edit', [PenjualanController::class, 'edit'])
    ->middleware('role:staff,kepala')
    ->name('penjualan.edit');

Route::put('/penjualan/{id}', [PenjualanController::class, 'update'])
    ->middleware('role:staff,kepala')
    ->name('penjualan.update');

Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])
    ->middleware('role:staff,kepala')
    ->name('penjualan.destroy');

// Semua role bisa melihat daftar resep
Route::get('/resep-menu', [ResepMenuController::class, 'index'])
    ->middleware('role:staff,kepala,owner')
    ->name('resep-menu.index');

// Hanya kepala & owner yang bisa CRUD
Route::get('/resep-menu/create', [ResepMenuController::class, 'create'])
    ->middleware('role:kepala,owner')
    ->name('resep-menu.create');

Route::post('/resep-menu', [ResepMenuController::class, 'store'])
    ->middleware('role:kepala,owner')
    ->name('resep-menu.store');

Route::get('/resep-menu/{id_menu}/edit', [ResepMenuController::class, 'edit'])
    ->middleware('role:kepala,owner')
    ->name('resep-menu.edit');

Route::put('/resep-menu/{id_menu}', [ResepMenuController::class, 'update'])
    ->middleware('role:kepala,owner')
    ->name('resep-menu.update');

Route::delete('/resep-menu/{id_menu}', [ResepMenuController::class, 'destroy'])
    ->middleware('role:kepala,owner')
    ->name('resep-menu.destroy');

// Laporan Penjualan
Route::get('/laporan/penjualan', [ReportController::class, 'penjualan'])
    ->middleware('role:staff,kepala,owner')
    ->name('laporan.penjualan');

// Laporan Pembelian
Route::get('/laporan/pembelian', [ReportController::class, 'pembelian'])
    ->middleware('role:kepala,owner')
    ->name('laporan.pembelian');

// Laporan Stok Menipis
Route::get('/laporan/stok-menipis', [ReportController::class, 'stokMenipis'])
    ->middleware('role:staff,kepala,owner')
    ->name('laporan.stok-menipis');

// export laporan penjualan
Route::get('/laporan/penjualan/export/excel', [ReportController::class, 'exportPenjualanExcel'])
    ->middleware('role:kepala,owner')
    ->name('laporan.penjualan.export.excel');

Route::get('/laporan/penjualan/export/pdf', [ReportController::class, 'exportPenjualanPdf'])
    ->middleware('role:kepala,owner')
    ->name('laporan.penjualan.export.pdf');

// export laporan pembelian
Route::get('/laporan/pembelian/export/excel', [ReportController::class, 'exportPembelianExcel'])
    ->middleware('role:kepala,owner')
    ->name('laporan.pembelian.export.excel');

Route::get('/laporan/pembelian/export/pdf', [ReportController::class, 'exportPembelianPdf'])
    ->middleware('role:kepala,owner')
    ->name('laporan.pembelian.export.pdf');

// export laporan stok menipis
Route::get('/laporan/stok-menipis/export/excel', [ReportController::class, 'exportStokMenipisExcel'])
    ->middleware('role:kepala,owner')
    ->name('laporan.stok-menipis.export.excel');

Route::get('/laporan/stok-menipis/export/pdf', [ReportController::class, 'exportStokMenipisPdf'])
    ->middleware('role:kepala,owner')
    ->name('laporan.stok-menipis.export.pdf');

// Manajemen User
Route::get('/manajemen-user', [UserController::class, 'index'])
    ->middleware('role:kepala,owner')
    ->name('manajemen-user.index');

Route::get('/manajemen-user/create', [UserController::class, 'create'])
    ->middleware('role:owner')
    ->name('manajemen-user.create');

Route::post('/manajemen-user', [UserController::class, 'store'])
    ->middleware('role:owner')
    ->name('manajemen-user.store');

Route::get('/manajemen-user/{id}/edit', [UserController::class, 'edit'])
    ->middleware('role:owner')
    ->name('manajemen-user.edit');

Route::put('/manajemen-user/{id}', [UserController::class, 'update'])
    ->middleware('role:owner')
    ->name('manajemen-user.update');

Route::delete('/manajemen-user/{id}', [UserController::class, 'destroy'])
    ->middleware('role:owner')
    ->name('manajemen-user.destroy');

// Profil
Route::get('/profil', [ProfileController::class, 'edit'])
    ->middleware('role:staff,kepala')
    ->name('profil.edit');

Route::put('/profil', [ProfileController::class, 'update'])
    ->middleware('role:staff,kepala')
    ->name('profil.update');

Route::get('/penjualan/{id}/nota', [PenjualanController::class, 'nota'])
    ->middleware('role:staff,kepala,owner')
    ->name('penjualan.nota');

Route::get('/penjualan/{id}/nota/pdf', [PenjualanController::class, 'notaPdf'])
    ->middleware('role:staff,kepala,owner')
    ->name('penjualan.nota.pdf');
});