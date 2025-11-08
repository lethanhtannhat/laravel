<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetDisplayController;
use App\Http\Controllers\admin\AssetAdminController;
use App\Http\Middleware\AdminSessionCheck;
// ==========================
// Public / Non-admin routes
// ==========================

// Main asset display page
Route::get('/asset-manager', [AssetDisplayController::class, 'index']);

Route::get('/login/admin-form', [AssetAdminController::class, 'showAdminLoginForm'])
    ->name('admin.login.form');

Route::post('/login/temp-admin', [AssetAdminController::class, 'tempAdminLogin'])
    ->name('temp.admin.login');

// ==========================
// Admin routes
// ==========================
Route::middleware(['web',AdminSessionCheck::class])->prefix('admin')->group(function () {

    // 1. Admin dashboard or asset list view
    Route::get('/', [AssetAdminController::class, 'index'])->name('admin.dashboard');

    // 2. GET: Show "Add Asset" form
    Route::get('/assets/add', [AssetAdminController::class, 'showAddAssetForm'])
        ->name('admin.assets.add');

    // 3. POST: Handle form submission to add new asset
    Route::post('/assets/add', [AssetAdminController::class, 'addNewAsset'])
        ->name('admin.assets.store');

    // Delete route (already have similar) - ensure this exists
    Route::delete('/assets/delete/{laptop_asset_id}', [AssetAdminController::class, 'deleteAsset'])
        ->name('admin.assets.delete');
    
    
    Route::post('/assets/update/{id}', [AssetAdminController::class, 'updateAsset'])
        ->name('admin.assets.update');
    });



