<?php

use App\Http\Controllers\BoatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

require __DIR__ . '/auth.php';

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('boats', BoatController::class);
    Route::resource('maintenances', MaintenanceController::class);
});
