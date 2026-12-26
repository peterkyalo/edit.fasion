@extends('store.layouts.app')

@section('title', 'Order Confirmed | EDIT. Fashion')
@section('content')
<div class="max-w-[900px] mx-auto px-4 sm:px-5 py-10">
    <div class="bg-[#e8f7ee] border-l-4 border-bag p-6 sm:p-8">
        <p class="text-xs font-black uppercase tracking-widest text-bag">Order Confirmed</p>
        <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight mt-2">Thanks, {{ explode(' ', $order->full_name)[0] }}!</h1>
        <p class="text-sm text-ink mt-2">Your order <strong>{{ $order->order_number }}</strong> is in. We'll send a confirmation to {{ $order->email }}.</p>
    </div>

    <div class="border border-hairline mt-6 p-6">
        <div class="flex flex-wrap justify-between gap-4 border-b border-hairline pb-4 text-sm">
            <div><p class="field-label">Order Number</p><p class="font-bold">{{ $order->order_number }}</p></div>
            <div><p class="field-label">Placed On</p><p class="font-bold">{{ $order->placed_at->format('d M Y, H:i') }}</p></div>
            <div><p class="field-label">Delivery To</p><p class="font-bold">{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['postcode'] }}</p></div>
        </div>
        <div class="divide-y divide-hairline">
            @foreach ($order->items as $item)
                <div class="py-4 flex gap-4 items-center">
                    <img src="{{ $item->image }}" alt="{{ $item->product_name }}" class="w-16 h-20 object-cover bg-surface">
                    <div class="flex-1 text-sm min-w-0">
                        <p class="font-black uppercase text-xs">{{ $item->brand_name }}</p>
                        <p class="truncate">{{ $item->product_name }}</p>
                        <p class="text-xs text-muted">{{ $item->colour }} · Size {{ $item->size }} · Qty {{ $item->quantity }}</p>
                    </div>
                    <span class="font-bold text-sm">{{ money($item->line_total) }}</span>
                </div>
            @endforeach
        </div>
        <div class="border-t border-hairline pt-4 space-y-2 text-sm max-w-xs ml-auto">
            <div class="flex justify-between"><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
            @if ($order->discount > 0)<div class="flex justify-between text-bag"><span>Discount</span><span>-{{ money($order->discount) }}</span></div>@endif
            <div class="flex justify-between"><span>Delivery</span><span>{{ $order->shipping == 0 ? 'FREE' : money($order->shipping) }}</span></div>
            <div class="flex justify-between font-black text-base border-t border-hairline pt-2"><span>Total</span><span>{{ money($order->total) }}</span></div>
        </div>
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="{{ route('shop') }}" class="btn-dark text-xs">CONTINUE SHOPPING</a>
        @auth<a href="{{ route('account.orders') }}" class="btn-outline text-xs">VIEW MY ORDERS</a>@endauth
    </div>
</div>
@endsection
