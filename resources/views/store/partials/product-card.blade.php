@php
    $images = $product->images->values();
    $main = $images[0]?->url ?? $product->image_url;
    $alt = $images[1]?->url ?? null;
    $saved = in_array($product->id, $wishlistIds ?? []);
    $sizes = $product->variants->where('is_active', true)->filter(fn ($v) => $v->stock > 0)->pluck('size')->values();
@endphp
<article class="card-hover group relative bg-white" data-product-id="{{ $product->id }}">
    <div class="relative overflow-hidden bg-surface">
        <a href="{{ route('product.show', $product->slug) }}" class="block relative aspect-[3/4]">
            <img src="{{ $main }}" alt="{{ $product->name }}" loading="lazy" class="product-img main-img">
            @if ($alt)
                <img src="{{ $alt }}" alt="{{ $product->name }} alternate view" loading="lazy" class="product-img alt-img absolute inset-0">
            @endif
        </a>

        <div class="absolute top-2 left-2 flex flex-col gap-1 pointer-events-none">
            @if ($product->is_on_sale)
                <span class="bg-sale text-white text-[11px] font-black uppercase px-2 py-1">-{{ $product->discount_percent }}%</span>
            @elseif ($product->is_new)
                <span class="bg-white text-black text-[11px] font-black uppercase px-2 py-1">NEW</span>
            @endif
        </div>

        <button type="button" data-wishlist="{{ $product->id }}"
                aria-label="{{ $saved ? 'Remove from saved items' : 'Save item' }}"
                class="absolute top-2 right-2 w-8 h-8 bg-white/90 hover:bg-white flex items-center justify-center transition-colors {{ $saved ? 'text-sale' : 'text-black' }}">
            <svg class="w-[17px] h-[17px]" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="square" d="M12 20.5l-1.4-1.3C5.4 14.4 2 11.4 2 7.8 2 5 4.2 3 6.9 3c1.7 0 3.4.8 5.1 2.5C13.7 3.8 15.4 3 17.1 3 19.8 3 22 5 22 7.8c0 3.6-3.4 6.6-8.6 11.4L12 20.5z"/></svg>
        </button>

        {{-- Quick-add size bar on hover (desktop) --}}
        @if ($sizes->count() > 0)
            <div class="absolute left-0 right-0 bottom-0 bg-white/95 border-t border-hairline px-2 py-2 hidden group-hover:block">
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted mb-1.5 text-center">Quick add</p>
                <div class="flex flex-wrap justify-center gap-1">
                    @foreach ($sizes->take(7) as $size)
                        <button type="button" data-quick-add="{{ $product->id }}" data-size="{{ $size }}"
                                class="min-w-[28px] h-7 px-1.5 text-[11px] font-bold border border-hairline hover:border-black hover:bg-black hover:text-white transition-colors">{{ $size }}</button>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="pt-2.5 pb-1">
        <a href="{{ route('product.show', $product->slug) }}" class="block text-[13px] font-bold uppercase tracking-wide text-ink truncate">{{ $product->brand?->name }}</a>
        <a href="{{ route('product.show', $product->slug) }}" class="block text-[13px] text-black truncate mt-0.5 hover:underline">{{ $product->name }}</a>
        <div class="flex items-baseline gap-2 mt-1">
            <span class="text-[14px] font-bold {{ $product->is_on_sale ? 'text-sale' : 'text-black' }}">{{ money($product->price) }}</span>
            @if ($product->is_on_sale)
                <span class="text-[12px] text-muted-alt line-through">{{ money($product->compare_at_price) }}</span>
            @endif
        </div>
        <div class="flex items-center gap-1.5 mt-1.5">
            @if ($product->colour_hex)
                <span class="w-3 h-3 rounded-full border border-hairline inline-block" style="background:{{ $product->colour_hex }}" title="{{ $product->colour }}"></span>
            @endif
            <span class="text-[11px] text-muted">{{ $product->colour }}</span>
        </div>
        @if ($sizes->isEmpty())
            <p class="text-[11px] font-bold uppercase text-sale mt-1">Sold out</p>
        @endif
    </div>
</article>
