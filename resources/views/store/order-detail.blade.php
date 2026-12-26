@extends('store.layouts.app')

@section('title', $order->order_number . ' | EDIT. Fashion')
@section('content')
<div class="max-w-[900px] mx-auto px-4 sm:px-5 pt-6">
    <a href="{{ route('account.orders') }}" class="text-xs font-bold uppercase underline">&larr; Back to orders</a>
    <div class="flex flex-wrap items-end justify-between gap-3 mt-3 border-b border-hairline pb-4">
        <div><h1 class="text-3xl font-black uppercase tracking-tight">{{ $order->order_number }}</h1><p class="text-sm text-muted mt-0.5">Placed {{ $order->placed_at->format('d M Y, H:i') }}</p></div>
        <span class="bg-ink text-white text-xs font-black uppercase tracking-widest px-4 py-2">{{ $order->status }}</span>
    </div>

    <div class="grid sm:grid-cols-2 gap-6 mt-6 text-sm">
        <div class="border border-hairline p-4">
            <p class="field-label">Delivery Address</p>
            <p class="font-bold">{{ $order->full_name }}</p>
            <p>{{ $order->shipping_address['line1'] }}{{ ! empty($order->shipping_address['line2']) ? ', ' . $order->shipping_address['line2'] : '' }}</p>
            <p>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['postcode'] }}</p>
            <p>{{ $order->shipping_address['country'] }}</p>
            @if ($order->tracking_number)<p class="mt-2 font-bold text-bag">Tracking: {{ $order->tracking_number }}</p>@endif
        </div>
        <div class="border border-hairline p-4">
            <p class="field-label">Order Info</p>
            <p>Email: {{ $order->email }}</p>
            <p>Delivery: <strong class="uppercase">{{ $order->delivery_method }}</strong></p>
            <p>Payment: <strong class="uppercase">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Card' }}</strong></p>
        </div>
    </div>

    <div class="border border-hairline mt-6 divide-y divide-hairline">
        @foreach ($order->items as $item)
            <div class="p-4 flex gap-4 items-center">
                <img src="{{ $item->image }}" alt="{{ $item->product_name }}" class="w-16 h-20 object-cover bg-surface">
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-black uppercase">{{ $item->brand_name }}</p>
                    <a href="{{ route('product.show', $item->product_slug) }}" class="text-sm font-semibold hover:underline">{{ $item->product_name }}</a>
                    <p class="text-xs text-muted">{{ $item->colour }} · Size {{ $item->size }} · Qty {{ $item->quantity }}</p>
                </div>
                <span class="font-bold text-sm">{{ money($item->line_total) }}</span>
            </div>
        @endforeach
    </div>

    <div class="max-w-xs ml-auto mt-5 space-y-2 text-sm">
        <div class="flex justify-between"><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
        @if ($order->discount > 0)<div class="flex justify-between text-bag"><span>Discount ({{ $order->coupon_code }})</span><span>-{{ money($order->discount) }}</span></div>@endif
        <div class="flex justify-between"><span>Delivery</span><span>{{ $order->shipping == 0 ? 'FREE' : money($order->shipping) }}</span></div>
        <div class="flex justify-between font-black text-base border-t border-hairline pt-2"><span>Total</span><span>{{ money($order->total) }}</span></div>
    </div>
</div>
@endsection
