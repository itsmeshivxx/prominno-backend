<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminAuthApiController;
use App\Http\Controllers\Api\SellerAuthApiController;
use App\Http\Controllers\Api\AdminSellerApiController;
use App\Http\Controllers\Api\SellerProductApiController;

/*
|--------------------------------------------------------------------------
| AUTH APIs
|--------------------------------------------------------------------------
*/
Route::post('/admin/login', [AdminAuthApiController::class, 'login']);
Route::post('/seller/login', [SellerAuthApiController::class, 'login']);

/*
|--------------------------------------------------------------------------
| ADMIN APIs
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/admin/sellers', [AdminSellerApiController::class, 'store']);
    Route::get('/admin/sellers', [AdminSellerApiController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| SELLER APIs
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/seller/products', [SellerProductApiController::class, 'store']);
    Route::get('/seller/products', [SellerProductApiController::class, 'index']);
    Route::delete('/seller/products/{id}', [SellerProductApiController::class, 'destroy']);
});
