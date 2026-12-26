<?php

use App\Http\Controllers\BirthdayController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BirthdayController::class, 'showPassword'])->name('password');
Route::post('/verify-password', [BirthdayController::class, 'verifyPassword'])->name('password.verify');

Route::get('/ucapan', [BirthdayController::class, 'showUcapan'])->name('ucapan');

// Hanya bisa diakses lewat URL langsung (tidak ada tombol/link dari halaman lain)
Route::get('/balas-rahasia', [BirthdayController::class, 'showResponse'])->name('response');