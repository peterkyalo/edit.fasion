@extends('store.layouts.app')

@section('title', 'EDIT. Fashion | Created by us, styled by you')

@section('content')
{{-- Split editorial hero --}}
<section class="max-w-[1600px] mx-auto px-2 sm:px-5 pt-3">
    <div class="grid md:grid-cols-2 gap-2 sm:gap-3">
        @foreach ([['banner' => $heroWomen, 'fallback' => 'images/banners/hero-women.jpg'], ['banner' => $heroMen, 'fallback' => 'images/banners/hero-men.jpg']] as $slot)
            @php $b = $slot['banner']; @endphp
            <a href="{{ $b?->cta_link ?? ($loop->first ? route('women') : route('men')) }}" class="relative block group overflow-hidden bg-surface aspect-[16/11] md:aspect-[4/3.6]">
                <img src="{{ image_url($b?->image ?? $slot['fallback']) }}" alt="{{ $b?->title ?? 'New season' }}"
                     class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 text-white">
                    <h1 class="text-2xl sm:text-4xl lg:text-[46px] font-black uppercase tracking-tight leading-[1.02] max-w-md">{{ $b?->title ?? 'THE NEW SEASON EDIT' }}</h1>
                    <p class="text-xs sm:text-sm mt-2 max-w-sm text-white/90 hidden sm:block">{{ $b?->subtitle }}</p>
                    <span class="inline-flex items-center gap-2 bg-white text-black text-xs font-black uppercase tracking-wide px-5 h-10 mt-4 group-hover:bg-lime transition-colors">
                        {{ $b?->cta_text ?? 'SHOP NOW' }} <span aria-hidden="true">&rarr;</span>
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Quick category tabs strip --}}
<section class="max-w-[1600px] mx-auto px-4 sm:px-5 mt-6">
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 text-xs font-bold uppercase tracking-wide">
        <a href="{{ route('shop') }}" class="border border-ink px-4 py-2.5 hover:bg-ink hover:text-white whitespace-nowrap">Shop All</a>
        @foreach ($featuredCategories as $c)
            <a href="{{ route('category', $c->slug) }}" class="border border-hairline px-4 py-2.5 hover:border-black whitespace-nowrap">{{ $c->name }}</a>
        @endforeach
        <a href="{{ route('sale') }}" class="bg-sale text-white px-4 py-2.5 whitespace-nowrap">Up to 30% Off</a>
    </div>
</section>

{{-- New in --}}
<section class="max-w-[1600px] mx-auto px-4 sm:px-5 mt-10">
    <div class="flex items-end justify-between mb-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">New In</h2>
            <p class="text-sm text-muted mt-0.5">Fresh drops, just landed</p>
        </div>
        <a href="{{ route('new-in') }}" class="text-xs font-black uppercase tracking-wide underline underline-offset-4 hover:text-bag">View All</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-2 sm:gap-x-3 gap-y-7">
        @foreach ($newIn as $product)
            @include('store.partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

{{-- Two editorial banners --}}
@if ($editorials->count())
<section class="max-w-[1600px] mx-auto px-2 sm:px-5 mt-12">
    <div class="grid sm:grid-cols-2 gap-2 sm:gap-3">
        @foreach ($editorials as $b)
            <a href="{{ $b->cta_link }}" class="relative block group overflow-hidden bg-surface aspect-[16/9] sm:aspect-[16/8]">
                <img src="{{ image_url($b->image) }}" alt="{{ $b->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
                <div class="absolute inset-y-0 left-0 p-6 sm:p-9 flex flex-col justify-center text-white max-w-sm">
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-lime mb-2">EDIT. EXCLUSIVE</p>
                    <h2 class="text-2xl sm:text-4xl font-black uppercase leading-none tracking-tight">{{ $b->title }}</h2>
                    <p class="text-xs sm:text-sm text-white/85 mt-2 hidden sm:block">{{ $b->subtitle }}</p>
                    <span class="mt-4 inline-flex items-center gap-2 border-b-2 border-white pb-1 text-xs font-black uppercase tracking-wide w-fit group-hover:border-lime group-hover:text-lime">{{ $b->cta_text }} &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- Trending now --}}
<section class="max-w-[1600px] mx-auto px-4 sm:px-5 mt-12">
    <div class="flex items-end justify-between mb-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">Trending Now</h2>
            <p class="text-sm text-muted mt-0.5">The pieces everyone is adding to bag</p>
        </div>
        <a href="{{ route('shop', ['sort' => 'popular']) }}" class="text-xs font-black uppercase tracking-wide underline underline-offset-4 hover:text-bag">View All</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-2 sm:gap-x-3 gap-y-7">
        @foreach ($trending as $product)
            @include('store.partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

{{-- Shop by category tiles --}}
<section class="max-w-[1600px] mx-auto px-4 sm:px-5 mt-14">
    <div class="flex items-end justify-between mb-4">
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">Shop By Category</h2>
        <a href="{{ route('shop') }}" class="text-xs font-black uppercase tracking-wide underline underline-offset-4 hover:text-bag">All Categories</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
        @foreach ($featuredCategories as $c)
            <a href="{{ route('category', $c->slug) }}" class="group relative block overflow-hidden bg-surface aspect-[4/5]">
                <img src="{{ image_url($c->image) }}" alt="{{ $c->name }}" class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                    <p class="text-base sm:text-lg font-black uppercase tracking-wide">{{ $c->name }}</p>
                    <span class="text-[11px] uppercase tracking-wide underline underline-offset-2">Shop Now</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Sale --}}
<section class="max-w-[1600px] mx-auto px-4 sm:px-5 mt-14">
    <div class="flex items-end justify-between mb-4 border-t-4 border-sale pt-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-sale">Sale: Up To 30% Off</h2>
            <p class="text-sm text-muted mt-0.5">Good styles, better prices. While stocks last.</p>
        </div>
        <a href="{{ route('sale') }}" class="text-xs font-black uppercase tracking-wide underline underline-offset-4 hover:text-sale">Shop All Sale</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-2 sm:gap-x-3 gap-y-7">
        @foreach ($sale as $product)
            @include('store.partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

{{-- Brands strip --}}
<section class="max-w-[1600px] mx-auto px-4 sm:px-5 mt-14 mb-4">
    <div class="flex items-end justify-between mb-4">
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">Our Brands</h2>
        <a href="{{ route('brands') }}" class="text-xs font-black uppercase tracking-wide underline underline-offset-4 hover:text-bag">All Brands</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-5 border border-hairline">
        @foreach ($brands as $b)
            <a href="{{ route('brand', $b->slug) }}" class="border-r border-b border-hairline p-6 flex items-center justify-center text-center hover:bg-surface transition-colors">
                <span class="text-base sm:text-lg font-black uppercase tracking-widest">{{ $b->name }}</span>
            </a>
        @endforeach
    </div>
</section>
@endsection
