<?php

use App\Http\Controllers\Admin\FlavorController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\TubController;
use Illuminate\Support\Facades\Route;

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1') // máx. 5 intentos por minuto
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Stock en tiempo real
    Route::get('/', DashboardController::class)->name('dashboard');

    // Escaneo de QR (todos los roles)
    Route::get('/escanear', [ScanController::class, 'index'])->name('scan');
    Route::get('/escanear/cubeta/{code}', [ScanController::class, 'lookup'])->name('scan.lookup');
    Route::post('/escanear/cubeta/{tub:code}/movimiento', [ScanController::class, 'store'])->name('scan.store');

    // Cubetas y trazabilidad
    Route::get('/cubetas', [TubController::class, 'index'])->name('tubs.index');
    Route::get('/cubetas/{tub}', [TubController::class, 'show'])->name('tubs.show');

    // Administración
    Route::middleware('role:admin')->group(function () {
        Route::get('/lotes', [BatchController::class, 'index'])->name('batches.index');
        Route::get('/lotes/nuevo', [BatchController::class, 'create'])->name('batches.create');
        Route::post('/lotes', [BatchController::class, 'store'])->name('batches.store');
        Route::get('/lotes/{batch}', [BatchController::class, 'show'])->name('batches.show');
        Route::get('/lotes/{batch}/etiquetas', [BatchController::class, 'labels'])->name('batches.labels');

        Route::resource('sabores', FlavorController::class)
            ->parameters(['sabores' => 'flavor'])
            ->names('flavors')
            ->except('show');

        Route::resource('ubicaciones', LocationController::class)
            ->parameters(['ubicaciones' => 'location'])
            ->names('locations')
            ->except('show');

        Route::resource('usuarios', UserController::class)
            ->parameters(['usuarios' => 'user'])
            ->names('users')
            ->except('show');
    });
});
