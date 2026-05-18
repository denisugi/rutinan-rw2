<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\RouletteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('residents', ResidentController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('events', EventController::class)->only(['index', 'store', 'update', 'destroy']);

Route::prefix('roulette')->name('roulette.')->group(function () {
    Route::get('/', [RouletteController::class, 'index'])->name('index');
    Route::post('/spin', [RouletteController::class, 'spin'])->name('spin');
    Route::get('/history', [RouletteController::class, 'history'])->name('history');
});