<?php

namespace App\Http\Controllers\Store;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController
{
    public function suggest(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['products' => [], 'terms' => []]);
        }

        $products = Product::active()->with(['images', 'brand'])
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('colour', 'like', "%{$q}%")
                    ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            })
            ->limit(6)->get()
            ->map(fn ($p) => [
                'name' => $p->name,
                'brand' => $p->brand?->name,
                'price' => money($p->price),
                'image' => $p->image_url,
                'url' => route('product.show', $p->slug),
                'on_sale' => $p->is_on_sale,
            ]);

        $terms = \App\Models\Category::active()
            ->where('name', 'like', "%{$q}%")->limit(4)->pluck('name')
            ->concat(\App\Models\Brand::active()->where('name', 'like', "%{$q}%")->limit(3)->pluck('name'))
            ->values();

        return response()->json(['products' => $products, 'terms' => $terms]);
    }
}
