<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(private Request $request) {}

    public function get(): Cart
    {
        $user = $this->request->user();
        $sessionId = $this->request->session()->get('cart_session_id');

        if (! $sessionId) {
            $sessionId = (string) \Illuminate\Support\Str::uuid();
            $this->request->session()->put('cart_session_id', $sessionId);
        }

        $attributes = $user
            ? ['user_id' => $user->id]
            : ['session_id' => $sessionId, 'user_id' => null];

        $cart = Cart::query()->where($attributes)->orderBy('id')->first();

        if (! $cart) {
            $cart = Cart::create(['session_id' => $sessionId] + $attributes);
        } elseif ($user && ! $cart->user_id) {
            $cart->update(['user_id' => $user->id]);
        }

        return $cart->load(['items.product.images', 'items.product.brand', 'items.variant']);
    }

    public function add(int $productId, ?string $size = null, int $quantity = 1): CartItem
    {
        $product = Product::findOrFail($productId);
        abort_unless($product->is_active, 404);

        $cart = $this->get();
        $variant = null;
        if ($size) {
            $variant = ProductVariant::where('product_id', $productId)
                ->where('size', $size)
                ->where('is_active', true)
                ->first();
            if (! $variant) {
                throw ValidationException::withMessages(['size' => "Size {$size} is unavailable for this item."]);
            }
        }

        $existing = $cart->items()
            ->where('product_id', $productId)
            ->when($variant, fn ($q) => $q->where('product_variant_id', $variant->id), fn ($q) => $q->whereNull('product_variant_id'))
            ->first();

        $newQuantity = ($existing?->quantity ?? 0) + $quantity;
        if ($variant && $newQuantity > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => $variant->stock <= 0
                    ? "Size {$size} is sold out."
                    : "Only {$variant->stock} left in size {$size}.",
            ]);
        }
        $newQuantity = min(20, $newQuantity);

        if ($existing) {
            $existing->update(['quantity' => $newQuantity]);
            return $existing->fresh();
        }

        return $cart->items()->create([
            'product_id' => $productId,
            'product_variant_id' => $variant?->id,
            'size' => $size,
            'quantity' => $newQuantity,
        ]);
    }

    public function update(int $itemId, int $quantity): void
    {
        $item = $this->get()->items()->findOrFail($itemId);
        if ($quantity <= 0) {
            $item->delete();
            return;
        }

        if ($item->variant && $quantity > $item->variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => $item->variant->stock <= 0
                    ? "Size {$item->size} is sold out."
                    : "Only {$item->variant->stock} left in size {$item->size}.",
            ]);
        }
        $item->update(['quantity' => min(20, $quantity)]);
    }

    public function remove(int $itemId): void
    {
        $this->get()->items()->findOrFail($itemId)->delete();
    }

    public function clear(): void
    {
        $this->get()->items()->delete();
    }

    public function applyCoupon(string $code): array
    {
        $cart = $this->get();
        $coupon = Coupon::whereRaw('LOWER(code) = ?', [strtolower(trim($code))])->first();

        if (! $coupon) {
            return ['success' => false, 'message' => 'That promo code is not recognised.'];
        }
        if (! $coupon->isValid($cart->subtotal())) {
            $reason = ! $coupon->is_active ? 'expired'
                : ($coupon->expires_at?->isPast() ? 'expired'
                : ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses ? 'reached its usage limit'
                : 'requires a minimum spend of ' . money($coupon->min_amount)));

            return ['success' => false, 'message' => 'This code has ' . $reason . '.'];
        }

        $cart->update(['coupon_code' => $coupon->code]);
        return ['success' => true, 'message' => 'Promo code applied! You saved ' . money($coupon->discountFor($cart->subtotal())) . '.'];
    }

    public function removeCoupon(): void
    {
        $this->get()->update(['coupon_code' => null]);
    }

    public function mergeGuestCartOnLogin(?\App\Models\User $user): void
    {
        if (! $user) {
            return;
        }
        $sessionId = $this->request->session()->get('cart_session_id');
        if (! $sessionId) {
            return;
        }
        $guest = Cart::where('session_id', $sessionId)->whereNull('user_id')
            ->with(['items.product', 'items.variant'])->orderBy('id')->first();
        if (! $guest) {
            return;
        }
        DB::transaction(function () use ($guest, $user) {
            $userCart = Cart::firstOrCreate(['user_id' => $user->id], ['session_id' => $guest->session_id]);
            foreach ($guest->items as $item) {
                if (! $item->product || ! $item->product->is_active) {
                    continue;
                }
                $variant = $item->variant;
                if ($item->product_variant_id && (! $variant || ! $variant->is_active || $variant->stock <= 0)) {
                    continue;
                }
                $maxQty = $variant ? min(20, (int) $variant->stock) : 20;
                $existing = $userCart->items()->where('product_id', $item->product_id)
                    ->where('product_variant_id', $item->product_variant_id)->first();
                $quantity = min($maxQty, ($existing?->quantity ?? 0) + $item->quantity);
                if ($quantity <= 0) {
                    continue;
                }
                if ($existing) {
                    $existing->update(['quantity' => $quantity]);
                } else {
                    $userCart->items()->create([
                        'product_id' => $item->product_id,
                        'product_variant_id' => $item->product_variant_id,
                        'size' => $item->size,
                        'quantity' => $quantity,
                    ]);
                }
            }
            if ($guest->coupon_code && ! $userCart->coupon_code) {
                $userCart->update(['coupon_code' => $guest->coupon_code]);
            }
            $guest->delete();
        });
    }
}
