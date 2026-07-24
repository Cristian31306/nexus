<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Rutas UI
    Route::get('/market', [DashboardController::class, 'market'])->name('market');
    Route::get('/vehicle', [DashboardController::class, 'vehicle'])->name('vehicle');
    Route::get('/finances', [DashboardController::class, 'finances'])->name('finances');
    
    // Ingreso Manual (POST)
    Route::post('/market/purchase', [DashboardController::class, 'storeMarket'])->name('market.store');
    Route::post('/vehicle/log', [DashboardController::class, 'storeVehicle'])->name('vehicle.store');
    Route::post('/finances/transaction', [DashboardController::class, 'storeFinance'])->name('finances.store');
    Route::post('/notes', [DashboardController::class, 'storeNote'])->name('notes.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
