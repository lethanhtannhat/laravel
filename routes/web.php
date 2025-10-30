<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AssetDisplayController;

Route::get('/asset-manager', [AssetDisplayController::class, 'index']);
// routes/api.php
use App\Http\Controllers\Api\AssetUpdateController;

Route::post('/api/asset/update-status', [AssetUpdateController::class, 'updateStatus']);