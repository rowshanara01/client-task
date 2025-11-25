
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocationController;

Route::get('/health', function () {
    return response()->json(['status' => 'OK']);
});

// Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Location Routes
    Route::post('/location/update', [LocationController::class, 'updateLocation']);
    Route::get('/location/active-users', [LocationController::class, 'getActiveUsers']);
    Route::get('/location/history/{userId}', [LocationController::class, 'getUserHistory']);
});