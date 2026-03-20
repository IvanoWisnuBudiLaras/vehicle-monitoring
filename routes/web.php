<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\AuthController;

// Route Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Grouping Route yang butuh Login
Route::middleware(['auth'])->group(function () {
    Route::get('/', [VehicleController::class, 'index']);
    
    // Khusus Admin
    Route::middleware(['can:is-admin'])->group(function () {
        Route::get('/booking', [VehicleController::class, 'create']);
        Route::post('/booking', [VehicleController::class, 'store']);
        Route::get('/export-excel', [VehicleController::class, 'export']);
    });

    // Khusus Approver
    Route::middleware(['can:is-approver'])->group(function () {
        Route::get('/approval', [VehicleController::class, 'approval']);
        Route::post('/approve/{id}/{level}', [VehicleController::class, 'approve']);
    });
});
Route::get('/', [VehicleController::class, 'index']);
Route::get('/booking', [VehicleController::class, 'create']);
Route::post('/booking', [VehicleController::class, 'store']);
Route::get('/approval', [VehicleController::class, 'approval']);
Route::post('/approve/{id}/{level}', [VehicleController::class, 'approve']);
Route::get('/export-excel', [VehicleController::class, 'export']);
Route::get('/switch-role/{role}', [VehicleController::class, 'switchRole']);