<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WardController;
use App\Http\Controllers\ConfirmationController;
use App\Http\Controllers\DisputeController;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Wards
    Route::get('/wards', [WardController::class, 'index']);
    Route::get('/wards/{id}', [WardController::class, 'show']);

    // Reports
    Route::get('/reports', [ReportController::class, 'index']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::get('/reports/{id}', [ReportController::class, 'show']);
    Route::patch('/reports/{id}/status', [ReportController::class, 'updateStatus']);

    // Confirmations
    Route::post('/reports/{reportId}/confirmations', [ConfirmationController::class, 'store']);
    Route::delete('/reports/{reportId}/confirmations', [ConfirmationController::class, 'destroy']);

    // Disputes
    Route::post('/reports/{reportId}/disputes', [DisputeController::class, 'store']);
    Route::delete('/reports/{reportId}/disputes', [DisputeController::class, 'destroy']);
});
