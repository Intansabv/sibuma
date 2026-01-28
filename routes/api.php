<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UsahaController;
use App\Http\Controllers\Api\PendapatanController;

// Public Routes (tidak perlu login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (perlu login dengan token)
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth Routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    
    // Usaha Routes
    Route::get('/usaha', [UsahaController::class, 'index']);
    Route::post('/usaha', [UsahaController::class, 'store']);
    Route::get('/usaha/{id}', [UsahaController::class, 'show']);
    Route::put('/usaha/{id}', [UsahaController::class, 'update']);
    Route::delete('/usaha/{id}', [UsahaController::class, 'destroy']);
    
    // Pendapatan Routes
    Route::get('/pendapatan', [PendapatanController::class, 'index']);
    Route::post('/pendapatan', [PendapatanController::class, 'store']);
    Route::get('/pendapatan/{id}', [PendapatanController::class, 'show']);
    Route::put('/pendapatan/{id}', [PendapatanController::class, 'update']);
    Route::delete('/pendapatan/{id}', [PendapatanController::class, 'destroy']);
    
    // Admin Routes (hanya untuk admin)
    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [PendapatanController::class, 'dashboard']);
        Route::get('/admin/usaha', [UsahaController::class, 'getAllUsaha']);
        Route::get('/admin/pendapatan', [PendapatanController::class, 'getAllPendapatan']);
    });
});