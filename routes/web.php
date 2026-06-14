<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MahasiswaBookController;

/*
|--------------------------------------------------------------------------
| Welcome Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| PUSTAKAWAN / ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pustakawan'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('books', BookController::class);
    Route::resource('loans', LoanController::class);
});

/*
|--------------------------------------------------------------------------
| MAHASISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/mahasiswa/dashboard', [MahasiswaController::class, 'dashboard'])
        ->name('mahasiswa.dashboard');

    Route::get('/mahasiswa/books', [MahasiswaBookController::class, 'index'])
        ->name('mahasiswa.books.index');

    Route::get('/mahasiswa/books/{book}', [MahasiswaBookController::class, 'show'])
        ->name('mahasiswa.books.show');

    // 🔥 FIX IMPORTANT (ini yang sebelumnya bikin error)
    Route::get('/mahasiswa/loans', [LoanController::class, 'riwayat'])
        ->name('mahasiswa.loans.index');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';