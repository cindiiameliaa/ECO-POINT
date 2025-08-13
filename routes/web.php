<?php

use App\Http\Controllers\TrashController;
use App\Http\Controllers\RedeemController;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/setor-sampah', [TrashController::class, 'index'])->name('setor.index');
    Route::post('/setor-sampah', [TrashController::class, 'store'])->name('setor.store');

    Route::get('/tukar-poin', [RedeemController::class, 'index'])->name('redeem.index');
    Route::post('/tukar-poin', [RedeemController::class, 'store'])->name('redeem.store');

    Route::get('/tentang', [PageController::class, 'about'])->name('about');
});

require __DIR__.'/auth.php';

