<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · EDIT. Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell bg-surface text-ink min-h-screen">
@php
    $nav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin', 'icon' => 'M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z'],
        ['label' => 'Orders', 'route' => 'admin.orders.index', 'pattern' => 'admin/orders*', 'icon' => 'M5 3h14v18H5zM8 8h8M8 12h8M8 16h5'],
        ['label' => 'Products', 'route' => 'admin.products.index', 'pattern' => 'admin/products*', 'icon' => 'M4 7h16l-1 14H5L4 7zM9 7V5a3 3 0 016 0v2'],
        ['label' => 'Categories', 'route' => 'admin.categories.index', 'pattern' => 'admin/categories*', 'icon' => 'M3 5h7l2 2h9v12H3z'],
        ['label' => 'Brands', 'route' => 'admin.brands.index', 'pattern' => 'admin/brands*', 'icon' => 'M4 5h16v14H4zM8 9h8M8 13h5'],
        ['label' => 'Banners', 'route' => 'admin.banners.index', 'pattern' => 'admin/banners*', 'icon' => 'M3 5h18v14H3zM3 15l5-5 4 4 3-3 6 6'],
        ['label' => 'Promo Codes', 'route' => 'admin.coupons.index', 'pattern' => 'admin/coupons*', 'icon' => 'M3 8h18v3a2 2 0 000 4v3H3v-3a2 2 0 000-4V8z'],
        ['label' => 'Customers', 'route' => 'admin.customers.index', 'pattern' => 'admin/customers*', 'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 3.6-6 8-6s8 2 8 6'],
        ['label' => 'M-Pesa', 'route' => 'admin.mpesa.index', 'pattern' => 'admin/mpesa*', 'icon' => 'M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6'],
        ['label' => 'Settings', 'route' => 'admin.settings.index', 'pattern' => 'admin/settings*', 'icon' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM19 12l2-1-1-3-2 .5-1.5-1.5.5-2-3-1-1 2H10l-1-2-3 1 .5 2L5 8.5 3 8 2 11l2 1v2l-2 1 1 3 2-.5L8.5 19 8 21l3 1 1-2h2l1 2 3-1-.5-2L19 18l2 .5 1-3-2-1v-2z'],
    ];
@endphp
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="admin-sidebar w-[240px] shrink-0 bg-ink text-white flex flex-col fixed inset-y-0 left-0 z-40 -translate-x-full transition-transform lg:translate-x-0" id="admin-sidebar">
        <div class="h-[68px] px-5 flex items-center justify-between border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="text-[28px] font-black uppercase tracking-tighter leading-none">EDIT<span class="text-lime">.</span></a>
            <span class="text-[10px] font-black uppercase tracking-widest border border-lime text-lime px-1.5 py-0.5">ADMIN</span>
        </div>
        <nav class="flex-1 py-4 px-3 space-y-0.5 overflow-y-auto admin-scroll">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 text-[13px] font-bold uppercase tracking-wide transition-colors {{ request()->is($item['pattern']) && ($item['route'] !== 'admin.dashboard' || request()->routeIs('admin.dashboard')) ? 'bg-ink-active text-lime' : 'text-[#c8c8c8] hover:bg-ink-active hover:text-white' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="/" target="_blank" class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-[#c8c8c8] hover:text-lime">&#8599; View Storefront</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-[#c8c8c8] hover:text-[#ff8ca8]">&#8592; Sign Out</button>
            </form>
        </div>
    </aside>

    {{-- Main content --}}
    <div class="admin-main flex-1 min-w-0 flex flex-col">
        <header class="h-[68px] bg-white border-b border-hairline px-5 sm:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button type="button" id="admin-menu-btn" class="lg:hidden p-1.5" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>
                <h1 class="text-lg sm:text-xl font-black uppercase tracking-wide">@yield('heading', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4">
                <a href="/" target="_blank" class="hidden sm:inline-flex text-xs font-bold uppercase tracking-wide text-muted hover:text-black">View Site &#8599;</a>
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 bg-ink text-lime flex items-center justify-center text-xs font-black">{{ auth()->user()->initials }}</span>
                    <div class="hidden sm:block leading-tight">
                        <p class="text-xs font-black uppercase">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-muted">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-5 sm:p-8 max-w-[1600px] w-full mx-auto">
            @if (session('success'))
                <div class="bg-[#e8f7ee] border-l-4 border-bag text-[#016c39] px-4 py-3 mb-5 text-sm font-bold flex items-center justify-between" data-flash>
                    <span>{{ session('success') }}</span><button type="button" class="text-lg leading-none" data-dismiss-flash>&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-[#fdeaf0] border-l-4 border-sale text-sale px-4 py-3 mb-5 text-sm font-bold flex items-center justify-between" data-flash>
                    <span>{{ session('error') }}</span><button type="button" class="text-lg leading-none" data-dismiss-flash>&times;</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-[#fdeaf0] border-l-4 border-sale text-sale px-4 py-3 mb-5 text-xs font-bold">
                    @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Mobile sidebar backdrop --}}
<div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-30 hidden"></div>
@stack('scripts')
</body>
</html>
