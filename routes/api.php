<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\AuthController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // Authenticated user
    Route::get('/user', [AuthController::class, 'user']);

    // ======================================
    // PRODUCT API
    // ======================================

    // Public for authenticated users
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);

    // Admin only
    Route::middleware('can:manage-products')->group(function () {

        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::patch('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    });

    // ======================================
    // CATEGORY API
    // ======================================

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);

    Route::middleware('can:manage-products')->group(function () {

        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::patch('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    });

    // ======================================
    // CART API
    // ======================================

    Route::get('/carts', [CartController::class, 'index']);
    Route::get('/carts/{id}', [CartController::class, 'show']);

    Route::post('/carts/{id}/items', [CartController::class, 'addItem']);
    Route::put('/carts/{id}/items/{itemId}', [CartController::class, 'updateItem']);
    Route::delete('/carts/{id}/items/{itemId}', [CartController::class, 'removeItem']);

    // ======================================
    // ORDER API
    // ======================================

    Route::apiResource('orders', OrderController::class);

    // ======================================
    // ORDER ITEM API
    // ======================================

    Route::apiResource('order-items', OrderItemController::class);

    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [AuthController::class, 'logout']);

});
