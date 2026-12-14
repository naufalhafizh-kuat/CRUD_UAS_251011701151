<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModulController;
use Illuminate\Support\Facades\Route;

// Halaman publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/modul/{modul}', [HomeController::class, 'show'])->name('modul.detail');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.process')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Backend (wajib login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('moduls.index'))->name('admin');
    Route::get('moduls/export-pdf', [ModulController::class, 'exportPdf'])->name('moduls.pdf');
    Route::resource('moduls', ModulController::class);
});