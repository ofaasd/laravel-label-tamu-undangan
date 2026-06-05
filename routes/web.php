<?php

use App\Http\Controllers\TamuController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('tamu.index'));

Route::resource('tamu', TamuController::class);
Route::post('tamu/import', [TamuController::class, 'import'])->name('tamu.import');
Route::get('tamu-pdf', [TamuController::class, 'exportPdf'])->name('tamu.pdf');

// Simple authentication routes
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.perform');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
