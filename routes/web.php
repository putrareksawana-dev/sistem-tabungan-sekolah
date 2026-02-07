<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TuController;
use App\Http\Controllers\AuditorController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('auth.login');
});

// Group Auth: Harus login dulu baru bisa akses rute di bawah ini
Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); // Edit profile
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); // Update profile
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); // Hapus akun
    // -----------------------------------------------------------

    // 1. Pintu Masuk Utama (Redirector)
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // 2. Area TU
    Route::middleware('role:tu')->prefix('tu')->name('tu.')->group(function () {
        Route::get('/', [TuController::class, 'index'])->name('dashboard');
        // FITUR SETORAN
        Route::get('/setoran', [TuController::class, 'createReport'])->name('report.create'); 
        Route::post('/setoran', [TuController::class, 'store'])->name('store');
        //FITUR MUTASI (PINDAH CABANG)
        Route::get('/mutasi', [TuController::class, 'createMutation'])->name('mutation.create');
        Route::post('/mutasi', [TuController::class, 'storeMutation'])->name('mutation.store');
        // FITUR PENARIKAN
        Route::get('/penarikan', [TuController::class, 'createWithdrawal'])->name('withdrawal.create');
        Route::post('/penarikan', [TuController::class, 'storeWithdrawal'])->name('withdrawal.store');
    });

    // 3. Area Auditor
    Route::middleware('role:auditor')->prefix('auditor')->name('auditor.')->group(function () {
        Route::get('/', [AuditorController::class, 'index'])->name('dashboard');
        Route::patch('/approve/{id}', [AuditorController::class, 'approve'])->name('approve');
        Route::get('/pdf', [AuditorController::class, 'downloadPdf'])->name('pdf');
    });

    // 4. Area Owner
    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/', [OwnerController::class, 'index'])->name('dashboard');
    });
});

require __DIR__ . '/auth.php';
