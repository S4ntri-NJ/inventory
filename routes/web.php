<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengembalianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])
    ->name('home');

// Halaman welcome
Route::view('/welcome', 'welcome')->name('welcome');

// Resource Routes
Route::resource('barang', BarangController::class);
Route::resource('barang_keluar', BarangKeluarController::class);
Route::resource('pengembalian', PengembalianController::class);
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');