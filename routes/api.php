<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Api\ClassController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\RegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API Routes (for mobile app)
Route::prefix('v1')->group(function () {
    // Public routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{slug}', [CategoryController::class, 'show']);
    Route::get('/classes', [ClassController::class, 'index']);
    Route::get('/classes/{slug}', [ClassController::class, 'show']);
    Route::post('/registrations', [RegistrationController::class, 'store']);
    Route::get('/registrations/{code}', [RegistrationController::class, 'show']);

    // Admin authentication for API
    Route::post('/admin/login', [AuthController::class, 'apiLogin']);
    
    // Protected admin routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/admin/logout', [AuthController::class, 'apiLogout']);
    });
});
