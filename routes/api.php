<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Api\BarangApiController;
use App\Http\Controllers\Api\AuthApiController;

// Route Test
Route::get('/test', function () {
    return response()->json([
        'message' => 'API berhasil jalan'
    ]);
});

// Public Route (Login)
// Pastikan ini di luar route /test
Route::post('/login', [AuthApiController::class, 'login']);

// Protected Routes (Harus Login melalui Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // User & Admin bisa melihat katalog
    Route::get('/barangs', [BarangApiController::class, 'index']);
    Route::get('/barangs/{id}', [BarangApiController::class, 'show']);

    // Khusus Admin (Bisa tambah, edit, hapus)
    // Gate 'isAdmin' harus didefinisikan di AppServiceProvider
    Route::middleware('can:isAdmin')->group(function () {
        Route::post('/barangs', [BarangApiController::class, 'store']);
        Route::put('/barangs/{id}', [BarangApiController::class, 'update']);
        Route::delete('/barangs/{id}', [BarangApiController::class, 'destroy']);
    });
});