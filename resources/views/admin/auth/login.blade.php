<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In · EDIT.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f3f3f0] min-h-screen text-ink">
    <main class="min-h-screen grid lg:grid-cols-[1fr_480px]">
        <section class="hidden lg:flex flex-col justify-between p-12 bg-ink text-white">
            <a href="/" class="text-3xl font-black uppercase tracking-tighter">EDIT<span class="text-lime">.</span></a>
            <div class="max-w-xl">
                <p class="text-lime text-xs font-black uppercase tracking-[0.3em] mb-5">Admin workspace</p>
                <h1 class="text-6xl font-black uppercase leading-[0.9] tracking-tight">Run the store.<br>Shape the edit.</h1>
                <p class="mt-6 text-sm text-white/70 max-w-md">Manage catalogue, orders, customers, campaigns and M-Pesa payments from one secure workspace.</p>
            </div>
            <p class="text-[11px] text-white/50">Authorized personnel only</p>
        </section>
        <section class="flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-[390px]">
                <div class="lg:hidden mb-10"><a href="/" class="text-3xl font-black uppercase tracking-tighter">EDIT<span class="text-bag">.</span></a></div>
                <div class="mb-8">
                    <span class="inline-block bg-lime text-black text-[10px] font-black uppercase tracking-widest px-2 py-1 mb-5">Admin Portal</span>
                    <h2 class="text-3xl font-black uppercase tracking-tight">Welcome back</h2>
                    <p class="text-sm text-muted mt-2">Sign in to manage your store.</p>
                </div>
                @if ($errors->any())
                    <div class="border-l-4 border-sale bg-[#fff0f4] p-3 mb-5 text-xs text-sale font-bold">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                @if (session('success'))
                    <div class="border-l-4 border-bag bg-[#edf8f1] p-3 mb-5 text-xs text-bag font-bold">{{ session('success') }}</div>
                @endif
                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div><label for="admin-email" class="field-label">Email address</label><input id="admin-email" type="email" name="email" required value="{{ old('email') }}" class="field h-12" autocomplete="email" autofocus></div>
                    <div><label for="admin-password" class="field-label">Password</label><input id="admin-password" type="password" name="password" required class="field h-12" autocomplete="current-password"></div>
                    <label class="flex items-center gap-2 text-xs cursor-pointer"><input type="checkbox" name="remember" class="accent-black"> Keep me signed in</label>
                    <button type="submit" class="btn-dark w-full h-12 text-xs">SIGN IN TO DASHBOARD</button>
                </form>
                <a href="/" class="inline-block mt-8 text-xs font-bold underline">&larr; Back to storefront</a>
            </div>
        </section>
    </main>
</body>
</html>
