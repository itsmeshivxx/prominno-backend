<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AdminSessionAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSellerManagementController;
use App\Http\Controllers\Admin\AdminProductOverviewController;

/*
|--------------------------------------------------------------------------
| SELLER CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Seller\SellerSessionAuthController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\Seller\SellerProductManagementController;

/*
|--------------------------------------------------------------------------
| ADMIN AUTH (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminSessionAuthController::class, 'showLoginForm'])
    ->name('admin.login.form');

Route::post('/admin/login', [AdminSessionAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminSessionAuthController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin.access'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Seller Management
    Route::get('/admin/sellers', [AdminSellerManagementController::class, 'index'])
        ->name('admin.sellers.index');

    Route::get('/admin/sellers/create', [AdminSellerManagementController::class, 'create'])
        ->name('admin.sellers.create');

    Route::post('/admin/sellers/store', [AdminSellerManagementController::class, 'store'])
        ->name('admin.sellers.store');

    Route::get('/admin/sellers/{id}/edit', [AdminSellerManagementController::class, 'edit'])
        ->name('admin.sellers.edit');

    Route::put('/admin/sellers/{id}', [AdminSellerManagementController::class, 'update'])
        ->name('admin.sellers.update');

    Route::delete('/admin/sellers/{id}', [AdminSellerManagementController::class, 'destroy'])
        ->name('admin.sellers.delete');

    // ✅ ADMIN PRODUCT OVERVIEW (FIX)
    Route::get('/admin/products', [AdminProductOverviewController::class, 'index'])
        ->name('admin.products.index');

    Route::get('/admin/products/{id}/pdf', [AdminProductOverviewController::class, 'viewPdf'])
        ->name('admin.products.pdf');

    Route::get('/admin/products/{id}/edit', [AdminProductOverviewController::class, 'edit'])
    ->name('admin.products.edit');

Route::put('/admin/products/{id}', [AdminProductOverviewController::class, 'update'])
    ->name('admin.products.update');

Route::delete('/admin/products/{id}', [AdminProductOverviewController::class, 'destroy'])
    ->name('admin.products.delete');

    // Admin Product Create
Route::get('/admin/products/create', [AdminProductOverviewController::class, 'create'])
    ->name('admin.products.create');

Route::post('/admin/products/store', [AdminProductOverviewController::class, 'store'])
    ->name('admin.products.store');


});

/*
|--------------------------------------------------------------------------
| SELLER AUTH (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/seller/login', [SellerSessionAuthController::class, 'showLoginForm'])
    ->name('seller.login.form');

Route::post('/seller/login', [SellerSessionAuthController::class, 'login'])
    ->name('seller.login.submit');

Route::post('/seller/logout', [SellerSessionAuthController::class, 'logout'])
    ->name('seller.logout');

/*
|--------------------------------------------------------------------------
| SELLER PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'seller.access'])->group(function () {

    // Dashboard
    Route::get('/seller/dashboard', [SellerDashboardController::class, 'index'])
        ->name('seller.dashboard');

    // Product Management
    Route::get('/seller/products', [SellerProductManagementController::class, 'index'])
        ->name('seller.products.index');

    Route::get('/seller/products/create', [SellerProductManagementController::class, 'create'])
        ->name('seller.products.create');

    Route::post('/seller/products/store', [SellerProductManagementController::class, 'store'])
        ->name('seller.products.store');

    // PDF & Delete (Seller Only)
    Route::get('/seller/products/{id}/pdf', [SellerProductManagementController::class, 'viewPdf'])
        ->name('seller.products.pdf');

    Route::delete('/seller/products/{id}', [SellerProductManagementController::class, 'destroy'])
        ->name('seller.products.delete');
});
