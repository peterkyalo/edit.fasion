@extends('store.layouts.app')

@section('title', 'Sign In | EDIT. Fashion')
@section('content')
<section class="bg-[#f5f5f2] min-h-[680px] py-10 md:py-16">
    <div class="max-w-[1050px] mx-auto px-4">
        <div class="grid md:grid-cols-2 bg-white border border-hairline shadow-[0_18px_60px_rgba(0,0,0,.08)]">
            <div class="hidden md:flex flex-col justify-between min-h-[590px] p-10 bg-bag text-white">
                <p class="text-[11px] font-black uppercase tracking-[0.25em]">EDIT. member access</p>
                <div>
                    <h1 class="text-5xl font-black uppercase leading-[0.92] tracking-tight">Your style,<br>all in one place.</h1>
                    <p class="mt-5 text-sm text-white/80 max-w-sm">View orders, manage your details and keep a wishlist of the pieces you love.</p>
                </div>
                <p class="text-xs text-white/70">Fast checkout. Easy returns. Personal style.</p>
            </div>
            <div class="p-6 sm:p-10 md:p-12">
                <h2 class="text-3xl font-black uppercase tracking-tight">Sign in</h2>
                <p class="text-sm text-muted mt-2">Welcome back. Continue to your account.</p>

                @if ($errors->any())
                    <div class="border-l-4 border-sale bg-[#fff0f4] p-3 mt-6 text-xs text-sale font-bold">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="customer-email" class="field-label">Email address</label>
                        <input id="customer-email" type="email" name="email" required value="{{ old('email') }}" class="field h-12" autocomplete="email" autofocus>
                    </div>
                    <div>
                        <label for="customer-password" class="field-label">Password</label>
                        <input id="customer-password" type="password" name="password" required class="field h-12" autocomplete="current-password">
                    </div>
                    <label class="flex items-center gap-2 text-xs cursor-pointer">
                        <input type="checkbox" name="remember" class="accent-black"> Remember me
                    </label>
                    <button type="submit" class="btn-dark w-full h-12 text-xs">SIGN IN</button>
                </form>

                <div class="border-t border-hairline mt-8 pt-6 text-sm text-muted">
                    New to EDIT.? <a href="{{ route('register') }}" class="text-ink font-bold underline">Create an account</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
