<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Підключаємо всі наші контролери
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. ПУБЛІЧНІ СТОРІНКИ ---
// Головна сторінка каталогу
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products', [ProductController::class, 'index']); // Дублюємо для зручності

// Сторінка конкретного товару
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');


// --- 2. КОШИК (Доступний і гостям) ---
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');


// --- 3. АВТОРИЗАЦІЯ ---
// Маршрути: login, register, logout, password reset
Auth::routes();


// --- 4. ДЛЯ АВТОРИЗОВАНИХ КОРИСТУВАЧІВ (User & Admin) ---
Route::middleware(['auth'])->group(function () {
    
    // Кабінет користувача (Профіль)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    // Обране (Wishlist)
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{id}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});


// --- 5. АДМІН-ПАНЕЛЬ (Тільки для Admin) ---
Route::middleware(['auth', 'is_admin'])->group(function () {
    
    // Головна сторінка адмінки (Дашборд)
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    // Управління товарами (CRUD)
    Route::get('/product/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Управління категоріями (Resource Controller)
    Route::resource('categories', CategoryController::class);
});