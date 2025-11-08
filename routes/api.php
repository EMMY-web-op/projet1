<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\LotController;
use App\Http\Controllers\StockMovementController;

Route::middleware('api')->group(function () {
    Route::apiResource('produits', ProductController::class);
    Route::apiResource('fournisseurs', SupplierController::class);
    Route::apiResource('lots', LotController::class);
    Route::apiResource('mouvements', StockMovementController::class);
});

