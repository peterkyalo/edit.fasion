<?php

namespace App\Http\Controllers\Store;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController
{
    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->increment('views_count');
        $product->load(['images', 'variants', 'brand', 'category']);

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with(['images', 'brand'])
            ->limit(8)->get();

        if ($related->count() < 8) {
            $extra = Product::active()->whereKeyNot($product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->forGender($product->gender)
                ->with(['images', 'brand'])
                ->limit(8 - $related->count())->get();
            $related = $related->concat($extra);
        }

        $recentlyViewedIds = array_filter((array) $request->session()->get('recently_viewed', []), fn ($id) => $id !== $product->id);
        $recentlyViewed = Product::active()->whereIn('id', array_slice($recentlyViewedIds, 0, 6))
            ->with(['images', 'brand'])->get()->sortBy(fn ($p) => array_search($p->id, $recentlyViewedIds));
        $request->session()->put('recently_viewed', array_slice(array_merge([$product->id], $recentlyViewedIds), 0, 8));

        return view('store.product', compact('product', 'related', 'recentlyViewed'));
    }

    public function quickView(Product $product): JsonResponse
    {
        abort_unless($product->is_active, 404);
        $product->load(['images', 'variants', 'brand']);

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'brand' => $product->brand->name,
            'price' => money($product->price),
            'compare_at_price' => $product->is_on_sale ? money($product->compare_at_price) : null,
            'discount_percent' => $product->discount_percent,
            'colour' => $product->colour,
            'image' => $product->image_url,
            'variants' => $product->variants->where('is_active', true)->values()->map(fn ($v) => [
                'id' => $v->id, 'size' => $v->size, 'stock' => $v->stock,
            ]),
            'description' => $product->short_description,
            'url' => route('product.show', $product->slug),
        ]);
    }
}
