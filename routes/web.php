<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsenController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ROUTE SISWA
Route::resource('siswa', SiswaController::class)
    ->only(['index', 'store', 'show', 'update', 'destroy']);

// ROUTE ABSENSI
Route::get('/absensi', [AbsenController::class, 'index'])
    ->name('absen.index');

Route::post('/absensi', [AbsenController::class, 'store'])
    ->name('absen.store');

Route::get('/absensi/{id}', [AbsenController::class, 'show'])
    ->name('absen.show');

Route::put('/absensi/{id}', [AbsenController::class, 'update'])
    ->name('absen.update');

Route::delete('/absensi/{id}', [AbsenController::class, 'destroy'])
    ->name('absen.destroy');
