<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;

Route::prefix('plasticwear')->group(function () {

    /* ======================
       USER PAGES
    ======================= */
    Route::get('/', fn() => view('plasticwear.home'))->name('plasticwear.home');
    Route::get('/about', fn() => view('plasticwear.about'))->name('plasticwear.about');
    // Product Page 
    Route::get('/product', [ProductController::class, 'showUserProducts'])
    ->name('plasticwear.product');


    /* CONTACT FORM (USER) */
    Route::get('/contact', [ContactMessageController::class, 'create'])
        ->name('plasticwear.contact.create');
    Route::post('/contact', [ContactMessageController::class, 'store'])
        ->name('plasticwear.contact.store');

    /* CART SYSTEM */
    Route::get('/cart', [CartController::class, 'index'])
        ->name('plasticwear.cart');

    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('plasticwear.cart.add');

    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('plasticwear.cart.remove');

    Route::post('/cart/checkout', [CartController::class, 'checkout'])
        ->name('plasticwear.cart.checkout');

    /* ADMIN AUTH */
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
        ->name('plasticwear.admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->name('plasticwear.admin.login.submit');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('plasticwear.admin.logout');

    /* ======================
       ADMIN PANEL
    ======================= */
    Route::middleware('adminAuth')->prefix('admin')->name('plasticwear.admin.')->group(function () {

        // PRODUCT CRUD
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class,'index'])->name('index');
            Route::get('/create', [ProductController::class,'create'])->name('create');
            Route::post('/', [ProductController::class,'store'])->name('store');
            Route::get('/{product}/edit', [ProductController::class,'edit'])->name('edit');
            Route::put('/{product}', [ProductController::class,'update'])->name('update');
            Route::delete('/{product}', [ProductController::class,'destroy'])->name('destroy');
        });
    });

});