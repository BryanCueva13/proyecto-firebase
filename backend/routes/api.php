<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ExternalApiController;
use App\Http\Controllers\TestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ============================================
// TEST ENDPOINTS (Solo desarrollo)
// ============================================
Route::post('/test/supabase', [TestController::class, 'testSupabase']);
Route::get('/test/config', [TestController::class, 'testConfig']);

// ============================================
// AUTENTICACIÓN (Públicas)
// ============================================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});

// ============================================
// PRODUCTOS
// ============================================
// Públicas (lectura)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Protegidas (solo admin)
Route::middleware('isAdmin')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::post('/products/{id}', [ProductController::class, 'update']); // Para form-data con _method
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});

// ============================================
// FAVORITOS (Requieren autenticación)
// ============================================
Route::get('/favorites', [FavoriteController::class, 'index']);
Route::post('/favorites', [FavoriteController::class, 'store']);
Route::delete('/favorites/{productId}', [FavoriteController::class, 'destroy']);

// ============================================
// COMENTARIOS
// ============================================
// Públicas (lectura)
Route::get('/comments/{productId}', [CommentController::class, 'index']);

// Protegidas (crear comentario requiere autenticación)
Route::post('/comments', [CommentController::class, 'store']);

// ============================================
// API EXTERNA
// ============================================
Route::get('/external', [ExternalApiController::class, 'index']);
Route::get('/external/weather', [ExternalApiController::class, 'weather']);
