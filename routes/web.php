<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;

// Accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes publiques : catalogue
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')
    ->name('products.show');

Route::get('/categories/{category}/products', [ProductController::class, 'byCategory'])
    ->name('categories.products');

// Authentification
Route::get('/register', [WebAuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [WebAuthController::class, 'register']);

Route::get('/login', [WebAuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [WebAuthController::class, 'login']);

// Routes réservées aux administrateurs
Route::middleware(['auth', 'can:manage-products'])->group(function () {

    // Produits
    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

    // Catégories
    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->name('categories.create');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    // Gestion des commandes (administrateur)
    Route::get('/admin/orders', [OrderController::class, 'adminIndex'])
        ->name('admin.orders.index');

    Route::get('/admin/orders/{order}', [OrderController::class, 'adminShow'])
        ->whereNumber('order')
        ->name('admin.orders.show');

    Route::patch('/admin/orders/{order}', [OrderController::class, 'adminUpdate'])
        ->whereNumber('order')
        ->name('admin.orders.update');
});

// Routes réservées aux utilisateurs connectés
Route::middleware('auth')->group(function () {

    // Panier
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/cart/items/{item}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::delete('/cart/clear', [CartController::class, 'clear'])
        ->name('cart.clear');

    // Checkout
    Route::get('/checkout', [OrderController::class, 'checkout'])
        ->name('checkout');

    // Commandes du client
    Route::post('/orders', [OrderController::class, 'store'])
        ->name('web.orders.store');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('web.orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->whereNumber('order')
        ->name('web.orders.show');

    // Dashboard et déconnexion
    Route::get('/dashboard', [WebAuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [WebAuthController::class, 'logout'])
        ->name('logout');
});
