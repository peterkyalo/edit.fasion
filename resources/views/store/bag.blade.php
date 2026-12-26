@extends('store.layouts.app')

@section('title', 'Your Bag | EDIT. Fashion')
@section('content')
<div class="max-w-[1200px] mx-auto px-4 sm:px-5 pt-6">
    <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">Shopping Bag <span class="text-muted">({{ $cart->count() }})</span></h1>

    @if ($cart->items->isEmpty())
        <div class="bg-surface mt-6 p-14 text-center">
            <p class="text-xl font-black uppercase tracking-wide">Your bag is empty</p>
            <p class="text-sm text-muted mt-2">Discover the new season edit and find your next favourite piece.</p>
            <a href="{{ route('shop') }}" class="btn-dark mt-6 text-xs">START SHOPPING</a>
        </div>
    @else
        <div class="grid lg:grid-cols-[1fr_360px] gap-8 mt-6 items-start">
            <div class="divide-y divide-hairline border-t border-hairline">
                @foreach ($cart->items as $item)
                    @php $p = $item->product; @endphp
                    <div class="py-5 flex gap-4 sm:gap-6">
                        <a href="{{ route('product.show', $p->slug) }}" class="w-[110px] sm:w-[140px] shrink-0">
                            <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full aspect-[3/4] object-cover bg-surface">
                        </a>
                        <div class="flex-1 min-w-0 text-sm">
                            <p class="text-xs font-black uppercase tracking-wide">{{ $p->brand?->name }}</p>
                            <a href="{{ route('product.show', $p->slug) }}" class="text-base font-semibold hover:underline block mt-0.5">{{ $p->name }}</a>
                            <p class="text-xs text-muted mt-1">{{ $p->colour }} · {{ $item->size ? 'Size ' . $item->size : 'One size' }}</p>
                            <p class="text-sm font-bold mt-2 {{ $p->is_on_sale ? 'text-sale' : '' }}">{{ money($p->price) }}</p>
                            <div class="flex flex-wrap items-center gap-4 mt-4">
                                <div class="flex items-center border border-hairline h-9">
                                    <button type="button" data-cart-qty="{{ $item->id }}" data-qty="{{ $item->quantity - 1 }}" class="w-9 h-full font-bold hover:bg-surface">-</button>
                                    <span class="w-10 text-center font-bold text-sm">{{ $item->quantity }}</span>
                                    <button type="button" data-cart-qty="{{ $item->id }}" data-qty="{{ $item->quantity + 1 }}" class="w-9 h-full font-bold hover:bg-surface">+</button>
                                </div>
                                <button type="button" data-cart-remove="{{ $item->id }}" class="text-xs underline text-muted hover:text-sale">Remove</button>
                            </div>
                        </div>
                        <div class="text-right font-black text-sm shrink-0">{{ money($item->line_total) }}</div>
                    </div>
                @endforeach
            </div>

            <aside class="bg-surface p-5 lg:sticky lg:top-[120px]">
                <h2 class="text-sm font-black uppercase tracking-widest mb-4">Order Summary</h2>

                {{-- Coupon form --}}
                <form action="{{ route('bag.coupon') }}" method="POST" class="mb-5 flex" id="coupon-form">
                    @csrf
                    <input type="text" name="code" value="{{ $cart->coupon_code }}" placeholder="Promo code" class="field h-10 text-xs uppercase">
                    <button type="submit" class="bg-ink text-white px-4 text-xs font-black uppercase h-10 shrink-0">Apply</button>
                </form>
                <p id="coupon-message" class="text-xs mb-3 hidden"></p>

                <div id="bag-summary">@include('store.partials.cart-summary', ['cart' => $cart])</div>

                <a href="{{ route('checkout.index') }}" class="btn-bag w-full mt-5 text-xs">CHECKOUT</a>
                <a href="{{ route('shop') }}" class="block text-center text-xs font-bold uppercase tracking-wide mt-4 underline">Continue Shopping</a>
            </aside>
        </div>
    @endif
</div>
@endsection
