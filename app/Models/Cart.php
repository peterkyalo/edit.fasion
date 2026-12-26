<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['session_id', 'user_id', 'coupon_code'];

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_code', 'code');
    }

    public function subtotal(): float
    {
        return (float) $this->items->sum(fn (CartItem $item) => $item->quantity * (float) $item->product->price);
    }

    public function discount(): float
    {
        $coupon = $this->coupon()->first();
        if (! $coupon || ! $coupon->isValid($this->subtotal())) {
            return 0;
        }
        return $coupon->discountFor($this->subtotal());
    }

    public function shipping(): float
    {
        $threshold = (float) (setting('free_shipping_threshold', 40));
        $afterDiscount = $this->subtotal() - $this->discount();
        if ($afterDiscount >= $threshold) {
            return 0;
        }
        return (float) setting('standard_shipping', 3.99);
    }

    public function total(): float
    {
        return max(0, $this->subtotal() - $this->discount() + $this->shipping());
    }

    public function count(): int
    {
        return (int) $this->items->sum('quantity');
    }
}
