@extends('store.layouts.app')

@section('title', 'Sign In | EDIT. Fashion')
@section('content')
<div class="max-w-[440px] mx-auto px-4 py-12">
    <h1 class="text-3xl font-black uppercase tracking-tight">Sign In</h1>
    <p class="text-sm text-muted mt-1">Welcome back. Sign in to track orders and save your favourites.</p>

    @if ($errors->any())
        <div class="bg-[#fdeaf0] border-l-4 border-sale p-3 mt-5 text-xs text-sale font-bold">
            @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="field-label">Email Address</label>
            <input type="email" name="email" required value="{{ old('email') }}" class="field" autocomplete="email">
        </div>
        <div>
            <label class="field-label">Password</label>
            <input type="password" name="password" required class="field" autocomplete="current-password">
        </div>
        <label class="flex items-center gap-2 text-xs cursor-pointer"><input type="checkbox" name="remember" class="accent-black"> Remember me</label>
        <button type="submit" class="btn-dark w-full text-xs">SIGN IN</button>
    </form>

    <p class="text-sm text-muted mt-6">New to EDIT.? <a href="{{ route('register') }}" class="text-black font-bold underline">Create an account</a></p>
    <div class="bg-surface p-4 mt-6 text-xs text-muted">
        <p class="font-black uppercase text-ink mb-1">Demo account</p>
        <p>customer@example.com / password</p>
        <p class="mt-1">Admin: admin@editfashion.com / password</p>
    </div>
</div>
@endsection
