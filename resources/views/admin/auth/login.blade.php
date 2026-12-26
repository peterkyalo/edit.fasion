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
<body class="bg-ink min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-[420px] bg-white p-8 sm:p-10">
        <a href="/" class="text-[34px] font-black uppercase tracking-tighter leading-none text-ink">EDIT<span class="text-bag">.</span></a>
        <span class="inline-block bg-lime text-black text-[10px] font-black uppercase tracking-widest px-2 py-0.5 mt-2">Admin Portal</span>
        <h1 class="text-2xl font-black uppercase tracking-wide mt-7">Sign In</h1>
        <p class="text-xs text-muted mt-1">Manage products, orders, campaigns and store settings.</p>

        @if ($errors->any())
            <div class="bg-[#fdeaf0] border-l-4 border-sale p-3 mt-5 text-xs text-sale font-bold">
                @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif
        @if (session('success'))
            <div class="bg-[#e8f7ee] border-l-4 border-bag p-3 mt-5 text-xs text-bag font-bold">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-[#fdeaf0] border-l-4 border-sale p-3 mt-5 text-xs text-sale font-bold">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div><label class="field-label">Email Address</label><input type="email" name="email" required value="{{ old('email') }}" class="field" autocomplete="email"></div>
            <div><label class="field-label">Password</label><input type="password" name="password" required class="field" autocomplete="current-password"></div>
            <label class="flex items-center gap-2 text-xs cursor-pointer"><input type="checkbox" name="remember" class="accent-black"> Remember me</label>
            <button type="submit" class="btn-dark w-full text-xs">SIGN IN TO DASHBOARD</button>
        </form>

        <div class="border-t border-hairline mt-8 pt-5 text-xs text-muted">
            <p class="font-black uppercase text-ink mb-1">Demo credentials</p>
            <p>admin@editfashion.com / password</p>
            <a href="/" class="inline-block mt-4 underline font-bold text-ink">&larr; Back to storefront</a>
        </div>
    </div>
</body>
</html>
