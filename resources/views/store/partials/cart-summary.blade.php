@php
    $subtotal = $cart->subtotal();
    $discount = $cart->discount();
    $shipping = $cart->shipping();
    $total = $cart->total();
    $threshold = (float) setting('free_shipping_threshold', 40);
    $remaining = max(0, $threshold - ($subtotal - $discount));
@endphp
<div class="space-y-3 text-sm">
    @if ($remaining > 0 && $cart->count() > 0)
        <div class="bg-surface p-3 text-[12px]">
            Spend <strong>{{ money($remaining) }}</strong> more for free standard delivery
            <div class="h-1.5 bg-hairline mt-2"><div class="h-full bg-bag" style="width:{{ min(100, round((($subtotal - $discount) / max(1, $threshold)) * 100)) }}%"></div></div>
        </div>
    @elseif ($cart->count() > 0)
        <div class="bg-[#e8f7ee] text-[#016c39] p-3 text-[12px] font-bold">You've unlocked free standard delivery!</div>
    @endif

    @if ($cart->coupon_code && $discount > 0)
        <div class="flex items-center justify-between bg-surface px-3 py-2 text-[12px]">
            <span class="font-bold uppercase tracking-wide">Code: {{ $cart->coupon_code }}</span>
            <form action="{{ route('bag.coupon.remove') }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="text-sale font-bold uppercase hover:underline" data-remove-coupon>Remove</button>
            </form>
        </div>
    @endif

    <div class="flex justify-between"><span>Subtotal</span><span class="font-bold">{{ money($subtotal) }}</span></div>
    @if ($discount > 0)
        <div class="flex justify-between text-bag"><span>Discount</span><span class="font-bold">-{{ money($discount) }}</span></div>
    @endif
    <div class="flex justify-between"><span>Delivery</span><span class="font-bold" data-summary-delivery>{{ $shipping == 0 ? 'FREE' : money($shipping) }}</span></div>
    <div class="flex justify-between border-t border-hairline pt-3 text-base font-black uppercase">
        <span>Total</span><span data-summary-total>{{ money($total) }}</span>
    </div>
    <p class="text-[11px] text-muted">Including VAT. Express delivery available at checkout.</p>
</div>
