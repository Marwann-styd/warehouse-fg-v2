<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logs', [DashboardController::class, 'storeLog'])->name('logs.store');
    Route::delete('/logs/{log}', [DashboardController::class, 'destroyLog'])->name('logs.destroy');

    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports.index');

    Route::get('/master-p2', [MasterController::class, 'index'])->name('master.index');
    Route::put('/master-p2/status', [MasterController::class, 'updateStatus'])->name('master.status.update');
    Route::post('/master-p2/products', [MasterController::class, 'storeProduct'])->name('master.products.store');
    Route::delete('/master-p2/products/{product}', [MasterController::class, 'destroyProduct'])->name('master.products.destroy');
});
