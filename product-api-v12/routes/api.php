<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/products', [ProductController::class, 'index']);

// Public Category Routes (Read-only)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{idOrSlug}', [CategoryController::class, 'show']);

// Protected Routes (Requires Bearer Token)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Welcome User
    Route::get('/welcome', function (\Illuminate\Http\Request $request) {
        return response()->json([
            'message' => 'Welcome to Product API!',
            'user' => $request->user()
        ]);
    });

    // User management
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Product endpoints
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::post('/products', function (\Illuminate\Http\Request $request) {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Access denied. Admin only.'], 403);
        }
        return app(ProductController::class)->store($request);
    });
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    // Category Endpoints
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    // Cart Endpoints
    Route::get('/cart', [CartController::class, 'show']);
    Route::post('/cart', [CartController::class, 'addToCart']);
    Route::put('/cart', [CartController::class, 'updateQuantity']);
    Route::delete('/cart/item/{productId}', [CartController::class, 'removeItem']);
    Route::delete('/cart', [CartController::class, 'clearCart']);

    // Customer Order Endpoints
    Route::post('/orders/checkout', [OrderController::class, 'checkout']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/reorder', [OrderController::class, 'reorder']);

    // =========================================================================
    // Admin Routes (ត្រូវប្រើ Prefix /admin ដើម្បីកុំឱ្យជាន់ Route ជាមួយ Customer)
    // =========================================================================
    Route::prefix('admin')->group(function () {
        
        // Check Admin Welcome
        Route::get('/', function (\Illuminate\Http\Request $request) {
            if (!$request->user()->isAdmin()) {
                return response()->json(['message' => 'Access denied. Admin only.'], 403);
            }
            return response()->json(['message' => 'Welcome Admin!', 'user' => $request->user()]);
        });

        // Admin Order Management
        Route::get('/orders', [OrderController::class, 'adminIndex']);
        Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);

        Route::get('/summary', [OrderController::class, 'summary']);
    });
});