<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\UserProductsController;
use Illuminate\Support\Facades\Route;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    // Authentication routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected routes (require authentication)
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

// GET /products (list) and GET /products/{product} (one product)
Route::apiResource('products', ProductController::class)->only(['index', 'show', 'store', 'destroy'])->middleware('auth:api');

// PUT replaces the whole product (our own method name: replace)
Route::put('products/{product}', [ProductController::class, 'replace'])->middleware('auth:api');

// PATCH updates only the fields that were sent
Route::patch('products/{product}', [ProductController::class, 'update'])->middleware('auth:api');

// Authors are read only: list and show
Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

// Nested resource: /users/{user}/products
Route::apiResource('users.products', UserProductsController::class)->only(['index']);
