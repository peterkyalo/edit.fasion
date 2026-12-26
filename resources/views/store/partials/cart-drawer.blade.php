<div id="cart-drawer-backdrop" class="fixed inset-0 bg-black/50 z-[80] hidden" data-close-cart></div>
<div id="cart-drawer-panel" class="fixed top-0 right-0 bottom-0 w-full max-w-[420px] bg-white z-[81] flex flex-col shadow-2xl hidden">
    <div class="bg-ink text-white h-[60px] px-5 flex items-center justify-between shrink-0">
        <span class="text-lg font-black uppercase tracking-wide">Your Bag <span class="text-lime ml-1">({{ $cart->count() }})</span></span>
        <button type="button" data-close-cart class="text-2xl leading-none p-1 hover:opacity-70" aria-label="Close bag">&times;</button>
    </div>

    @if ($cart->items->isEmpty())
        <div class="flex-1 flex flex-col items-center justify-center px-6 text-center">
            <svg class="w-16 h-16 text-hairline mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M5 8h14l1 13H4L5 8zM9 8V6a3 3 0 016 0v2"/></svg>
            <p class="text-lg font-bold uppercase tracking-wide">Your bag is empty</p>
            <p class="text-sm text-muted mt-2">Looks like you haven't added anything yet. Start exploring the latest drops.</p>
            <a href="{{ route('shop') }}" class="btn-dark mt-6 text-xs">START SHOPPING</a>
        </div>
    @else
        <div class="flex-1 overflow-y-auto admin-scroll divide-y divide-hairline px-5">
            @foreach ($cart->items as $item)
                @php $p = $item->product; @endphp
                <div class="py-4 flex gap-3" data-cart-item="{{ $item->id }}">
                    <a href="{{ route('product.show', $p->slug) }}" class="w-[86px] shrink-0" data-close-cart>
                        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full aspect-[3/4] object-cover bg-surface">
                    </a>
                    <div class="flex-1 min-w-0 text-[13px]">
                        <p class="font-black uppercase text-ink truncate">{{ $p->brand?->name }}</p>
                        <a href="{{ route('product.show', $p->slug) }}" class="block truncate hover:underline" data-close-cart>{{ $p->name }}</a>
                        <p class="text-muted mt-0.5">{{ $item->size ? 'Size: ' . $item->size : 'One size' }} · {{ $p->colour }}</p>
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center border border-hairline h-8">
                                <button type="button" data-cart-qty="{{ $item->id }}" data-qty="{{ $item->quantity - 1 }}" class="w-7 h-full font-bold hover:bg-surface">-</button>
                                <span class="w-8 text-center font-bold">{{ $item->quantity }}</span>
                                <button type="button" data-cart-qty="{{ $item->id }}" data-qty="{{ $item->quantity + 1 }}" class="w-7 h-full font-bold hover:bg-surface">+</button>
                            </div>
                            <span class="font-bold">{{ money($item->line_total) }}</span>
                        </div>
                        <button type="button" data-cart-remove="{{ $item->id }}" class="text-[11px] text-muted underline mt-1.5 hover:text-sale">Remove</button>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="border-t border-hairline px-5 py-4 shrink-0 bg-white" id="cart-drawer-summary">
            @include('store.partials.cart-summary', ['cart' => $cart])
            <div class="mt-4 grid grid-cols-2 gap-2">
                <a href="{{ route('bag.index') }}" class="btn-outline text-xs h-10" data-close-cart>VIEW BAG</a>
                <a href="{{ route('checkout.index') }}" class="btn-bag text-xs h-10" data-close-cart>CHECKOUT</a>
            </div>
        </div>
    @endif
</div>
