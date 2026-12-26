@php
    $currentGender = request()->is('women*') ? 'women' : (request()->is('men*') ? 'men' : null);
    $storeName = rtrim((string) setting('store_name', 'EDIT'), '.');
@endphp

{{-- Lime promo bar --}}
<div id="promo-bar" class="bg-lime text-black h-[30px] flex items-center justify-center px-8 text-[12px] md:text-[13px] font-bold uppercase tracking-wide relative">
    <span class="truncate">{{ $promoText }}</span>
    <button type="button" id="promo-close" aria-label="Dismiss" class="absolute right-3 top-1/2 -translate-y-1/2 text-black hover:opacity-60 text-lg leading-none px-1">&times;</button>
</div>

{{-- Main charcoal navigation --}}
<header class="bg-ink text-white sticky top-0 z-50" id="main-header">
    <div class="max-w-[1600px] mx-auto h-[60px] px-3 sm:px-5 flex items-center gap-3 sm:gap-6">
        <button type="button" id="mobile-menu-btn" class="lg:hidden p-2 -ml-1" aria-label="Open menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="square" d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>

        <a href="/" class="text-[28px] sm:text-[32px] font-black uppercase tracking-tighter leading-none shrink-0" aria-label="{{ $storeName }}. Home">{{ $storeName }}<span class="text-lime">.</span></a>

        <nav class="hidden lg:flex items-stretch h-full">
            <a href="{{ route('women') }}" data-mega="women"
               class="nav-label flex items-center px-5 h-full transition-colors {{ $currentGender === 'women' ? 'bg-ink-active' : 'hover:bg-ink-active' }}">WOMEN</a>
            <a href="{{ route('men') }}" data-mega="men"
               class="nav-label flex items-center px-5 h-full transition-colors {{ $currentGender === 'men' ? 'bg-ink-active' : 'hover:bg-ink-active' }}">MEN</a>
            <a href="{{ route('new-in') }}" class="nav-label flex items-center px-4 h-full hover:bg-ink-active transition-colors">NEW IN</a>
            <a href="{{ route('sale') }}" class="nav-label flex items-center px-4 h-full text-[#ff5c86] hover:bg-ink-active transition-colors">SALE</a>
        </nav>

        <div class="flex-1"></div>

        {{-- Search pill with live suggestions --}}
        <div class="relative w-full max-w-[280px] sm:max-w-[340px] hidden sm:block" id="search-wrap">
            <form action="{{ route('search') }}" method="GET" class="relative">
                <input type="search" id="header-search" name="q" value="{{ request('q') }}"
                       placeholder="Search for items and brands"
                       autocomplete="off"
                       class="search-pill placeholder:text-[#858585]">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-ink" aria-label="Search">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="square" d="M20 20l-4-4"/></svg>
                </button>
            </form>
            <div id="search-suggestions" class="hidden absolute left-0 right-0 top-[44px] bg-white text-black border border-hairline z-[60] shadow-lg max-h-[460px] overflow-y-auto"></div>
        </div>

        <div class="flex items-center gap-1 sm:gap-2 shrink-0">
            <button type="button" id="mobile-search-btn" class="sm:hidden p-2" aria-label="Search">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="square" d="M20 20l-4-4"/></svg>
            </button>
            <a href="{{ route('wishlist.index') }}" class="p-2 relative hover:opacity-70" aria-label="Saved items" title="Saved items">
                <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="square" d="M12 20.5l-1.4-1.3C5.4 14.4 2 11.4 2 7.8 2 5 4.2 3 6.9 3c1.7 0 3.4.8 5.1 2.5C13.7 3.8 15.4 3 17.1 3 19.8 3 22 5 22 7.8c0 3.6-3.4 6.6-8.6 11.4L12 20.5z"/></svg>
                <span id="wishlist-count" class="absolute -top-0.5 -right-0.5 bg-white text-ink text-[10px] font-black min-w-[16px] h-[16px] flex items-center justify-center px-1 {{ count($wishlistIds) ? '' : 'hidden' }}">{{ count($wishlistIds) }}</span>
            </a>
            <a href="{{ auth()->check() ? (auth()->user()->is_admin ? route('admin.dashboard') : route('account.index')) : route('login') }}"
               class="p-2 hover:opacity-70 hidden sm:inline-flex" aria-label="Account" title="Account">
                <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path stroke-linecap="square" d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg>
            </a>
            <button type="button" id="bag-toggle" class="p-2 relative hover:opacity-70" aria-label="Shopping bag" title="Shopping bag">
                <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="square" d="M5 8h14l1 13H4L5 8zM9 8V6a3 3 0 016 0v2"/></svg>
                <span id="bag-count" class="absolute -top-0.5 -right-0.5 bg-lime text-black text-[10px] font-black min-w-[17px] h-[17px] flex items-center justify-center px-1">{{ $cart->count() }}</span>
            </button>
        </div>
    </div>

    {{-- Secondary category sub-nav --}}
    <nav class="bg-ink-active h-[44px] overflow-x-auto no-scrollbar">
        <div class="max-w-[1600px] mx-auto px-3 sm:px-5 h-full flex items-center gap-1 whitespace-nowrap text-[13px] font-semibold uppercase tracking-wide">
            <a href="{{ route('new-in') }}" class="px-3 py-2 hover:bg-white/10">New In</a>
            <a href="{{ route('women') }}" class="px-3 py-2 hover:bg-white/10">Women</a>
            <a href="{{ route('men') }}" class="px-3 py-2 hover:bg-white/10">Men</a>
            @foreach ($navCategories->where('gender', 'women')->take(5) as $c)
                <a href="{{ route('category', $c->slug) }}" class="px-3 py-2 hover:bg-white/10">{{ $c->name }}</a>
            @endforeach
            <a href="{{ route('brands') }}" class="px-3 py-2 hover:bg-white/10">Brands</a>
            <a href="{{ route('sale') }}" class="px-3 py-2 text-[#ff8ca8] hover:bg-white/10 font-bold">Sale</a>
        </div>
    </nav>

    {{-- Mega menu (desktop) --}}
    <div id="mega-menu" class="hidden absolute left-0 right-0 top-[60px] bg-white text-black border-b border-hairline z-40 shadow-[0_12px_24px_rgba(0,0,0,0.12)]">
        <div class="max-w-[1600px] mx-auto px-6 py-7 grid grid-cols-4 gap-8">
            <div>
                <p class="text-xs font-black uppercase tracking-widest mb-3" id="mega-title">Shop by category</p>
                <ul id="mega-categories" class="space-y-2 text-sm"></ul>
            </div>
            <div>
                <p class="text-xs font-black uppercase tracking-widest mb-3">Featured edits</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('new-in') }}" class="hover:underline">New In</a></li>
                    <li><a href="{{ route('sale') }}" class="text-sale font-bold hover:underline">Sale</a></li>
                    <li><a href="{{ route('shop', ['is_new' => 1]) }}" class="hover:underline">Just Landed</a></li>
                    <li><a href="{{ route('brands') }}" class="hover:underline">All Brands</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs font-black uppercase tracking-widest mb-3">Top brands</p>
                <ul class="space-y-2 text-sm" id="mega-brands"></ul>
            </div>
            <div class="bg-surface p-4 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-widest mb-2">The season edit</p>
                    <p class="text-sm text-muted">Fresh fits and statement pieces added every week.</p>
                </div>
                <a href="{{ route('shop') }}" class="btn-dark mt-4 text-xs h-9">SHOP ALL</a>
            </div>
        </div>
    </div>

    {{-- Mobile search bar --}}
    <div id="mobile-search" class="hidden sm:hidden px-3 pb-3">
        <form action="{{ route('search') }}" method="GET" class="relative">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search for items and brands" class="search-pill placeholder:text-[#858585]">
            <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-ink" aria-label="Search">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="square" d="M20 20l-4-4"/></svg>
            </button>
        </form>
    </div>
</header>

{{-- Mobile navigation drawer --}}
<div id="mobile-drawer" class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-black/50" data-close-drawer></div>
    <div class="absolute left-0 top-0 bottom-0 w-[86%] max-w-sm bg-white overflow-y-auto">
        <div class="bg-ink text-white h-[60px] px-4 flex items-center justify-between">
            <span class="text-2xl font-black uppercase tracking-tighter">{{ $storeName }}<span class="text-lime">.</span></span>
            <button type="button" data-close-drawer class="text-2xl leading-none p-2">&times;</button>
        </div>
        <div class="p-4 space-y-1">
            <a href="{{ route('women') }}" class="block nav-label py-3 border-b border-hairline">WOMEN</a>
            <a href="{{ route('men') }}" class="block nav-label py-3 border-b border-hairline">MEN</a>
            <a href="{{ route('new-in') }}" class="block nav-label py-3 border-b border-hairline">NEW IN</a>
            <a href="{{ route('sale') }}" class="block nav-label py-3 text-sale border-b border-hairline">SALE</a>
            <p class="text-xs font-black uppercase tracking-widest mt-5 mb-2">Categories</p>
            @foreach ($navCategories as $c)
                <a href="{{ route('category', $c->slug) }}" class="block py-2 text-sm border-b border-hairline">{{ $c->name }}</a>
            @endforeach
            <p class="text-xs font-black uppercase tracking-widest mt-5 mb-2">More</p>
            <a href="{{ route('brands') }}" class="block py-2 text-sm border-b border-hairline">Brands</a>
            <a href="{{ route('wishlist.index') }}" class="block py-2 text-sm border-b border-hairline">Saved items</a>
            <a href="{{ auth()->check() ? route('account.index') : route('login') }}" class="block py-2 text-sm border-b border-hairline">My account</a>
            @if (auth()->check() && auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm font-bold text-bag border-b border-hairline">Admin dashboard</a>
            @endif
        </div>
    </div>
</div>
