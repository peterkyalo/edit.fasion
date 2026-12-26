<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class, fn ($app) => new CartService($app->make('request')));
    }

    public function boot(): void
    {
        View::composer(['store.*'], function ($view) {
            $cart = app(CartService::class)->get();
            $wishlistIds = auth()->check()
                ? auth()->user()->wishlists()->pluck('product_id')->all()
                : (array) session()->get('guest_wishlist', []);

            $view->with([
                'cart' => $cart,
                'wishlistIds' => $wishlistIds,
                'navCategories' => Category::active()->orderBy('sort_order')->get(),
                'navBrands' => Brand::active()->orderBy('name')->get(),
                'promoText' => setting('promo_bar_text', 'FREE DELIVERY ON ORDERS OVER KSh 5,000'),
                'currencySymbol' => currency_symbol(),
            ]);
        });
    }
}
