<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\TaskController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Route CRUD Task Baru
    Route::get('/tasks', [TaskController::class, 'index']);      // Tampilkan semua
    Route::post('/tasks', [TaskController::class, 'store']);     // Tambah
    Route::put('/tasks/{id}', [TaskController::class, 'update']); // Edit
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']); // Hapus
});