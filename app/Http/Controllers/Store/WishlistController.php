<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(): View
    {
        if (auth()->check()) {
            $products = auth()->user()->wishlistProducts()->with(['images', 'brand'])->get();
        } else {
            $ids = (array) session()->get('guest_wishlist', []);
            $products = Product::active()->whereIn('id', $ids)->with(['images', 'brand'])->get();
        }
        return view('store.wishlist', compact('products'));
    }

    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        if (auth()->check()) {
            $exists = auth()->user()->wishlists()->where('product_id', $product->id)->exists();
            if ($exists) {
                auth()->user()->wishlists()->where('product_id', $product->id)->delete();
                $saved = false;
            } else {
                auth()->user()->wishlists()->create(['product_id' => $product->id]);
                $saved = true;
            }
            $count = auth()->user()->wishlists()->count();
        } else {
            $ids = (array) session()->get('guest_wishlist', []);
            if (in_array($product->id, $ids)) {
                $ids = array_values(array_diff($ids, [$product->id]));
                $saved = false;
            } else {
                $ids[] = $product->id;
                $saved = true;
            }
            session()->put('guest_wishlist', $ids);
            $count = count($ids);
        }

        if ($request->expectsJson()) {
            return response()->json(['saved' => $saved, 'count' => $count, 'message' => $saved ? 'Saved to your wishlist' : 'Removed from your wishlist']);
        }
        return back()->with('success', $saved ? 'Saved to your wishlist.' : 'Removed from your wishlist.');
    }
}
