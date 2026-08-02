<?php
use App\Modules\Auth\Handlers\AuthHandler;
use App\Modules\Product\Handlers\GetProductHandler;
use App\Modules\Product\Handlers\CreateProductHandler;
use App\Modules\Product\Handlers\UpdateStockHandler;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. PUBLIC ENDPOINTS
// ==========================================
Route::post('/register', [AuthHandler::class, 'register']);
Route::post('/login', [AuthHandler::class, 'login']);

// Single Action Handlers untuk Read Data
Route::get('/products/{id}', GetProductHandler::class);


// ==========================================
// 2. PROTECTED ENDPOINTS
// ==========================================
Route::middleware('auth:api')->group(function () {
    
    Route::post('/logout', [AuthHandler::class, 'logout']);
    Route::get('/profile', [AuthHandler::class, 'profile']);

    // Single Action Handlers untuk Write/Update Data
    Route::post('/products', [CreateProductHandler::class, 'handle']);
    Route::patch('/products/{id}/stock', [UpdateStockHandler::class, 'handle']);
});