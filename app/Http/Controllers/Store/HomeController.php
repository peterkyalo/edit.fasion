<?php

namespace App\Http\Controllers\Store;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController
{
    public function index(): View
    {
        $heroWomen = Banner::active()->where('position', 'hero_women')->first();
        $heroMen = Banner::active()->where('position', 'hero_men')->first();
        $editorials = Banner::active()->whereIn('position', ['editorial_1', 'editorial_2'])->orderBy('sort_order')->get();

        $newIn = Product::active()->where('is_new', true)->with(['images', 'brand'])
            ->orderByDesc('created_at')->limit(8)->get();

        $trending = Product::active()->where('is_featured', true)->with(['images', 'brand'])
            ->orderByDesc('views_count')->limit(8)->get();

        $sale = Product::active()->whereNotNull('compare_at_price')
            ->whereColumn('compare_at_price', '>', 'price')
            ->with(['images', 'brand'])->orderByDesc('id')->limit(8)->get();

        $featuredCategories = Category::active()->whereNotNull('image')->orderBy('sort_order')->limit(8)->get();
        $brands = Brand::active()->orderBy('name')->limit(10)->get();

        return view('store.home', compact(
            'heroWomen', 'heroMen', 'editorials', 'newIn', 'trending', 'sale', 'featuredCategories', 'brands'
        ));
    }
}
