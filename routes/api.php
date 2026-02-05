<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaveRequestController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Leave Requests
    Route::get('/leave-requests', [LeaveRequestController::class, 'index']); // Logic inside controller handles role

    Route::middleware('role:employee')->group(function () {
        Route::post('/leave-requests', [LeaveRequestController::class, 'store']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::patch('/leave-requests/{id}/status', [LeaveRequestController::class, 'updateStatus']);
    });
});
