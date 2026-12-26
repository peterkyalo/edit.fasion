@extends('store.layouts.app')

@section('title', 'Create Account | EDIT. Fashion')
@section('content')
<div class="max-w-[440px] mx-auto px-4 py-12">
    <h1 class="text-3xl font-black uppercase tracking-tight">Create Account</h1>
    <p class="text-sm text-muted mt-1">Join EDIT. for faster checkout, order tracking and saved items.</p>

    @if ($errors->any())
        <div class="bg-[#fdeaf0] border-l-4 border-sale p-3 mt-5 text-xs text-sale font-bold">
            @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="field-label">Full Name</label>
            <input type="text" name="name" required value="{{ old('name') }}" class="field">
        </div>
        <div>
            <label class="field-label">Email Address</label>
            <input type="email" name="email" required value="{{ old('email') }}" class="field">
        </div>
        <div>
            <label class="field-label">Password (min 8 characters)</label>
            <input type="password" name="password" required class="field">
        </div>
        <div>
            <label class="field-label">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="field">
        </div>
        <button type="submit" class="btn-bag w-full text-xs">CREATE ACCOUNT</button>
    </form>

    <p class="text-sm text-muted mt-6">Already have an account? <a href="{{ route('login') }}" class="text-black font-bold underline">Sign in</a></p>
</div>
@endsection
