<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Store;
use Illuminate\Support\Facades\Route;

// ------------------------------------------------------------------
// Storefront
// ------------------------------------------------------------------
Route::get('/', [Store\HomeController::class, 'index'])->name('home');

Route::get('/shop', [Store\CatalogController::class, 'index'])->name('shop');
Route::get('/women', [Store\CatalogController::class, 'women'])->name('women');
Route::get('/men', [Store\CatalogController::class, 'men'])->name('men');
Route::get('/new-in', [Store\CatalogController::class, 'newIn'])->name('new-in');
Route::get('/sale', [Store\CatalogController::class, 'sale'])->name('sale');
Route::get('/category/{category:slug}', [Store\CatalogController::class, 'category'])->name('category');
Route::get('/brands', [Store\CatalogController::class, 'brands'])->name('brands');
Route::get('/brands/{brand:slug}', [Store\CatalogController::class, 'brand'])->name('brand');
Route::get('/search', [Store\CatalogController::class, 'search'])->name('search');
Route::get('/api/search/suggest', [Store\SearchController::class, 'suggest'])->name('search.suggest');

Route::get('/product/{product:slug}', [Store\ProductController::class, 'show'])->name('product.show');
Route::get('/api/product/{product:slug}', [Store\ProductController::class, 'quickView'])->name('product.quick-view');

Route::get('/bag', [Store\CartController::class, 'index'])->name('bag.index');
Route::post('/bag/add', [Store\CartController::class, 'add'])->name('bag.add');
Route::patch('/bag/items/{item}', [Store\CartController::class, 'update'])->name('bag.update');
Route::delete('/bag/items/{item}', [Store\CartController::class, 'remove'])->name('bag.remove');
Route::post('/bag/coupon', [Store\CartController::class, 'applyCoupon'])->name('bag.coupon');
Route::delete('/bag/coupon', [Store\CartController::class, 'removeCoupon'])->name('bag.coupon.remove');

Route::get('/wishlist', [Store\WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/{product}', [Store\WishlistController::class, 'toggle'])->name('wishlist.toggle');

Route::get('/checkout', [Store\CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [Store\CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/{order:order_number}/confirmation', [Store\CheckoutController::class, 'confirmation'])->name('order.confirmation');

Route::get('/login', [Store\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [Store\AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [Store\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [Store\AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [Store\AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [Store\AccountController::class, 'index'])->name('account.index');
    Route::post('/account/profile', [Store\AccountController::class, 'updateProfile'])->name('account.profile');
    Route::post('/account/addresses', [Store\AccountController::class, 'storeAddress'])->name('account.address');
    Route::get('/account/orders', [Store\AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{order}', [Store\AccountController::class, 'order'])->name('account.order');
});

Route::post('/newsletter', [Store\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/info', [Store\PageController::class, 'info'])->name('info');

// M-Pesa STK Push
Route::get('/mpesa/pay/{order:order_number}', [Store\MpesaController::class, 'show'])->name('mpesa.pay');
Route::post('/mpesa/initiate', [Store\MpesaController::class, 'initiate'])->name('mpesa.initiate');
Route::get('/mpesa/payments/{payment}/status', [Store\MpesaController::class, 'status'])->name('mpesa.status');
Route::post('/mpesa/payments/{payment}/simulate', [Store\MpesaController::class, 'simulate'])->name('mpesa.simulate');
Route::post('/mpesa/callback', [Store\MpesaController::class, 'callback'])->name('mpesa.callback');
Route::post('/mpesa/order/{order:order_number}/cancel', [Store\MpesaController::class, 'cancel'])->name('mpesa.cancel');

// ------------------------------------------------------------------
// Admin Dashboard
// ------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/products', [Admin\ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [Admin\ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [Admin\ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [Admin\ProductController::class, 'edit'])->name('products.edit');
        Route::post('/products/{product}/toggle', [Admin\ProductController::class, 'toggleStatus'])->name('products.toggle');
        Route::put('/products/{product}', [Admin\ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/brands', [Admin\BrandController::class, 'index'])->name('brands.index');
        Route::post('/brands', [Admin\BrandController::class, 'store'])->name('brands.store');
        Route::put('/brands/{brand}', [Admin\BrandController::class, 'update'])->name('brands.update');
        Route::delete('/brands/{brand}', [Admin\BrandController::class, 'destroy'])->name('brands.destroy');

        Route::get('/banners', [Admin\BannerController::class, 'index'])->name('banners.index');
        Route::post('/banners', [Admin\BannerController::class, 'store'])->name('banners.store');
        Route::put('/banners/{banner}', [Admin\BannerController::class, 'update'])->name('banners.update');
        Route::delete('/banners/{banner}', [Admin\BannerController::class, 'destroy'])->name('banners.destroy');

        Route::get('/coupons', [Admin\CouponController::class, 'index'])->name('coupons.index');
        Route::post('/coupons', [Admin\CouponController::class, 'store'])->name('coupons.store');
        Route::put('/coupons/{coupon}', [Admin\CouponController::class, 'update'])->name('coupons.update');
        Route::delete('/coupons/{coupon}', [Admin\CouponController::class, 'destroy'])->name('coupons.destroy');

        Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
        Route::get('/orders/{order}/invoice', [Admin\OrderController::class, 'invoice'])->name('orders.invoice');

        Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');

        Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::get('/mpesa', [Admin\SettingController::class, 'mpesa'])->name('mpesa.index');
        Route::post('/mpesa', [Admin\SettingController::class, 'updateMpesa'])->name('mpesa.update');
    });
});
