<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class OrderFulfillmentService
{
    /**
     * Finalise an order: validate stock, decrement inventory, count coupon usage and empty the cart.
     * Returns false when the order was already finalised or stock is no longer sufficient.
     */
    public function fulfill(Order $order, ?int $cartId = null, string $status = 'processing'): bool
    {
        return DB::transaction(function () use ($order, $cartId, $status) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $locked || $locked->status !== 'pending') {
                return false;
            }

            foreach ($locked->items as $item) {
                if (! $item->product_variant_id) {
                    continue;
                }
                $variant = ProductVariant::whereKey($item->product_variant_id)->first();
                if (! $variant || $variant->stock < $item->quantity) {
                    return false;
                }
            }

            foreach ($locked->items as $item) {
                if ($item->product_variant_id) {
                    ProductVariant::whereKey($item->product_variant_id)
                        ->decrement('stock', $item->quantity);
                }
            }

            if ($locked->coupon_code && $locked->discount > 0) {
                Coupon::where('code', $locked->coupon_code)->increment('used_count');
            }

            $locked->update(['status' => $status]);

            if ($cartId) {
                $cart = Cart::find($cartId);
                $cart?->items()->delete();
                $cart?->update(['coupon_code' => null]);
            }

            return true;
        });
    }
}
