<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EDIT. Fashion | Created by us, styled by you')</title>
    <meta name="description" content="@yield('description', 'Shop the latest women’s and men’s fashion at EDIT. New in drops, denim, dresses, tailoring, shoes and accessories.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="store-shell min-h-screen flex flex-col bg-white">
    @include('store.partials.header')

    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-[1600px] mx-auto w-full px-4 sm:px-5 pt-3" data-flash>
            @if (session('success'))
                <p class="bg-[#e8f7ee] border-l-4 border-bag text-[#016c39] px-4 py-3 text-sm font-bold">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p class="bg-[#fdeaf0] border-l-4 border-sale text-sale px-4 py-3 text-sm font-bold">{{ session('error') }}</p>
            @endif
            @foreach ($errors->all() as $error)
                <p class="bg-[#fdeaf0] border-l-4 border-sale text-sale px-4 py-2 text-xs font-bold mt-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('store.partials.footer')
    @include('store.partials.cart-drawer')
    @include('store.partials.quick-view')

    <div id="toast-container" class="fixed bottom-5 right-5 z-[100] flex flex-col gap-2 pointer-events-none"></div>

    <script>
        window.EDIT = {
            addToBagUrl: '{{ route('bag.add') }}',
            wishlistToggleBase: '{{ url('/wishlist') }}',
            cartCount: {{ $cart->count() }},
            csrf: '{{ csrf_token() }}'
        };
        window.EDIT_CURRENCY = { code: '{{ setting('currency', 'KES') }}', symbol: @json(currency_symbol()) };
    </script>
</body>
</html>
