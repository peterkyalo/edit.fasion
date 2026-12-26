@extends('store.layouts.app')

@section('title', $product->name . ' | ' . $product->brand?->name . ' | EDIT. Fashion')
@section('description', $product->short_description)

@section('content')
@php
    $images = $product->images->values();
    $saved = in_array($product->id, $wishlistIds ?? []);
    $variants = $product->variants->where('is_active', true)->values();
@endphp

<div class="max-w-[1600px] mx-auto px-4 sm:px-5 pt-5">
    <nav class="text-[12px] text-muted mb-5" aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-1.5">
            <li><a href="/" class="hover:text-black">Home</a></li>
            <li class="text-hairline">/</li>
            <li><a href="{{ route($product->gender === 'men' ? 'men' : 'women') }}" class="hover:text-black">{{ ucfirst($product->gender === 'unisex' ? 'women' : $product->gender) }}</a></li>
            <li class="text-hairline">/</li>
            <li><a href="{{ route('category', $product->category->slug) }}" class="hover:text-black">{{ $product->category->name }}</a></li>
            <li class="text-hairline">/</li>
            <li class="text-black font-semibold truncate max-w-[260px]">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="grid lg:grid-cols-[1fr_1fr] xl:grid-cols-[1.15fr_1fr] gap-6 lg:gap-10 items-start">
        {{-- Gallery --}}
        <div class="grid grid-cols-[68px_1fr] sm:grid-cols-[84px_1fr] gap-2 sm:gap-3" id="product-gallery">
            <div class="flex flex-col gap-2">
                @foreach ($images as $i => $img)
                    <button type="button" data-gallery-src="{{ $img->url }}" class="gallery-thumb border-2 {{ $i === 0 ? 'border-black' : 'border-transparent hover:border-hairline' }} bg-surface aspect-[3/4] overflow-hidden">
                        <img src="{{ $img->url }}" alt="{{ $img->alt }}" class="w-full h-full object-cover object-top">
                    </button>
                @endforeach
            </div>
            <div class="bg-surface aspect-[3/4] overflow-hidden relative">
                <img id="gallery-main" src="{{ $images[0]?->url ?? $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-top">
                @if ($product->is_on_sale)
                    <span class="absolute top-3 left-3 bg-sale text-white text-xs font-black uppercase px-3 py-1.5">-{{ $product->discount_percent }}% OFF</span>
                @elseif ($product->is_new)
                    <span class="absolute top-3 left-3 bg-white text-black text-xs font-black uppercase px-3 py-1.5">NEW IN</span>
                @endif
            </div>
        </div>

        {{-- Buy panel --}}
        <div class="lg:sticky lg:top-[120px]">
            <p class="text-xs font-black uppercase tracking-[0.12em] text-ink">
                <a href="{{ route('brand', $product->brand->slug) }}" class="hover:underline">{{ $product->brand->name }}</a>
            </p>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1 leading-snug">{{ $product->name }}</h1>
            <p class="text-sm text-muted mt-1">{{ $product->short_description }}</p>

            <div class="flex items-baseline gap-3 mt-4">
                <span class="text-2xl font-black {{ $product->is_on_sale ? 'text-sale' : '' }}">{{ money($product->price) }}</span>
                @if ($product->is_on_sale)
                    <span class="text-base text-muted-alt line-through">{{ money($product->compare_at_price) }}</span>
                    <span class="bg-sale text-white text-[11px] font-black px-2 py-0.5 uppercase">Save {{ money($product->compare_at_price - $product->price) }}</span>
                @endif
            </div>

            <div class="border-t border-hairline mt-5 pt-5">
                <p class="text-xs font-bold uppercase tracking-wide mb-2">Colour: <span class="font-normal normal-case">{{ $product->colour }}</span></p>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 border-2 border-black rounded-full p-0.5 inline-flex items-center justify-center">
                        <span class="w-full h-full rounded-full border border-hairline" style="background:{{ $product->colour_hex ?? '#333' }}"></span>
                    </span>
                </div>
            </div>

            {{-- Size selector --}}
            <div class="border-t border-hairline mt-5 pt-5">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-bold uppercase tracking-wide">Select Size</p>
                    <button type="button" id="size-guide-btn" class="text-[12px] underline hover:text-bag">Size Guide</button>
                </div>
                @if ($variants->isEmpty())
                    <p class="text-sm text-sale font-bold uppercase">Currently sold out</p>
                @else
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-2" id="size-options">
                        @foreach ($variants as $v)
                            <button type="button" data-select-size="{{ $v->size }}" data-stock="{{ $v->stock }}"
                                    @disabled($v->stock <= 0)
                                    class="h-11 border text-sm font-bold transition-colors {{ $v->stock <= 0 ? 'border-hairline text-hairline line-through cursor-not-allowed bg-surface' : 'border-hairline hover:border-black' }}">
                                {{ $v->size }}
                            </button>
                        @endforeach
                    </div>
                    <p id="size-error" class="text-xs text-sale font-bold mt-2 hidden">Please select a size first.</p>
                @endif
            </div>

            {{-- Actions --}}
            <div class="mt-5 flex gap-2">
                <button type="button" id="add-to-bag-btn" data-product-id="{{ $product->id }}"
                        class="btn-bag flex-1 text-sm tracking-widest" @disabled($variants->isEmpty() || $variants->sum('stock') <= 0)>
                    ADD TO BAG
                </button>
                <button type="button" data-wishlist="{{ $product->id }}" aria-label="Save item"
                        class="w-12 h-11 border border-hairline flex items-center justify-center hover:border-black {{ $saved ? 'text-sale' : '' }}">
                    <svg class="w-5 h-5" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="square" d="M12 20.5l-1.4-1.3C5.4 14.4 2 11.4 2 7.8 2 5 4.2 3 6.9 3c1.7 0 3.4.8 5.1 2.5C13.7 3.8 15.4 3 17.1 3 19.8 3 22 5 22 7.8c0 3.6-3.4 6.6-8.6 11.4L12 20.5z"/></svg>
                </button>
            </div>

            <div class="mt-4 text-[12px] text-muted space-y-2 border-t border-hairline pt-4">
                <p class="flex items-center gap-2"><span class="font-bold text-black">FREE DELIVERY</span> on orders over {{ money(setting('free_shipping_threshold', 40)) }}</p>
                <p class="flex items-center gap-2"><span class="font-bold text-black">FREE RETURNS</span> within 28 days · <a href="{{ route('info') }}#returns" class="underline">Details</a></p>
            </div>

            {{-- Details accordions --}}
            <div class="mt-6 border-t border-hairline">
                <details open class="border-b border-hairline group">
                    <summary class="py-3.5 text-xs font-black uppercase tracking-widest cursor-pointer flex justify-between items-center list-none">Product Details <span class="text-lg font-normal">+</span></summary>
                    <div class="pb-4 text-[13px] text-muted leading-relaxed">
                        <p>{{ $product->description }}</p>
                        @if ($product->fabric)<p class="mt-3"><strong class="text-black">Fabric:</strong> {{ $product->fabric }}</p>@endif
                        <p class="mt-3"><strong class="text-black">Product Code:</strong> {{ $product->sku }}</p>
                    </div>
                </details>
                <details class="border-b border-hairline">
                    <summary class="py-3.5 text-xs font-black uppercase tracking-widest cursor-pointer flex justify-between items-center list-none">Delivery &amp; Returns <span class="text-lg font-normal">+</span></summary>
                    <div class="pb-4 text-[13px] text-muted leading-relaxed">
                        <p>Standard delivery (3–5 working days): {{ money(setting('standard_shipping', 3.99)) }} or FREE over {{ money(setting('free_shipping_threshold', 40)) }}.</p>
                        <p class="mt-2">Express delivery (1–2 working days): {{ money(setting('express_shipping', 6.99)) }}.</p>
                        <p class="mt-2">Return items free within 28 days of delivery using our prepaid returns label.</p>
                    </div>
                </details>
                <details class="border-b border-hairline">
                    <summary class="py-3.5 text-xs font-black uppercase tracking-widest cursor-pointer flex justify-between items-center list-none">Size &amp; Fit <span class="text-lg font-normal">+</span></summary>
                    <div class="pb-4 text-[13px] text-muted leading-relaxed">
                        <p>True to size. Model wears a size S / UK 8 and is 175cm tall. For a relaxed fit, size up.</p>
                    </div>
                </details>
            </div>
        </div>
    </div>

    {{-- Related --}}
    @if ($related->isNotEmpty())
    <section class="mt-16">
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight mb-4">You Might Also Like</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-2 sm:gap-x-3 gap-y-7">
            @foreach ($related as $p)
                @include('store.partials.product-card', ['product' => $p])
            @endforeach
        </div>
    </section>
    @endif

    @if ($recentlyViewed->isNotEmpty())
    <section class="mt-14">
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight mb-4">Recently Viewed</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-2 sm:gap-x-3 gap-y-7">
            @foreach ($recentlyViewed as $p)
                @include('store.partials.product-card', ['product' => $p])
            @endforeach
        </div>
    </section>
    @endif
</div>

{{-- Size guide modal --}}
<div id="size-guide-modal" class="fixed inset-0 z-[95] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60" data-close-size-guide></div>
    <div class="relative bg-white w-full max-w-xl p-6 max-h-[85vh] overflow-y-auto admin-scroll">
        <button type="button" data-close-size-guide class="absolute top-3 right-4 text-3xl leading-none">&times;</button>
        <h2 class="text-xl font-black uppercase tracking-wide mb-4">Size Guide</h2>
        <p class="text-xs text-muted mb-4">Measurements are in cm. If you're between sizes, we recommend sizing up for a relaxed fit.</p>
        <table class="w-full text-xs border-collapse">
            <thead><tr class="bg-ink text-white uppercase"><th class="p-2 text-left">Size</th><th class="p-2">UK</th><th class="p-2">EU</th><th class="p-2">Bust / Chest</th><th class="p-2">Waist</th><th class="p-2">Hips</th></tr></thead>
            <tbody class="divide-y divide-hairline text-center">
                <tr><td class="p-2 font-bold text-left">XS</td><td>6</td><td>34</td><td>80</td><td>62</td><td>88</td></tr>
                <tr><td class="p-2 font-bold text-left">S</td><td>8</td><td>36</td><td>84</td><td>66</td><td>92</td></tr>
                <tr><td class="p-2 font-bold text-left">M</td><td>10</td><td>38</td><td>88</td><td>70</td><td>96</td></tr>
                <tr><td class="p-2 font-bold text-left">L</td><td>12</td><td>40</td><td>93</td><td>75</td><td>101</td></tr>
                <tr><td class="p-2 font-bold text-left">XL</td><td>14</td><td>42</td><td>98</td><td>80</td><td>106</td></tr>
                <tr><td class="p-2 font-bold text-left">XXL</td><td>16</td><td>44</td><td>103</td><td>85</td><td>111</td></tr>
            </tbody>
        </table>
        <p class="text-[11px] text-muted mt-4">Footwear sizes shown on shoe products are EU sizes.</p>
    </div>
</div>
@endsection
