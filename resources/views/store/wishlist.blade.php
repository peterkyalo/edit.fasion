@extends('store.layouts.app')

@section('title', 'Saved Items | EDIT. Fashion')
@section('content')
<div class="max-w-[1600px] mx-auto px-4 sm:px-5 pt-6">
    <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">Saved Items <span class="text-muted">({{ $products->count() }})</span></h1>

    @if ($products->isEmpty())
        <div class="bg-surface mt-6 p-14 text-center">
            <p class="text-xl font-black uppercase tracking-wide">Nothing saved yet</p>
            <p class="text-sm text-muted mt-2">Tap the heart on anything you like and we'll keep it right here.</p>
            <a href="{{ route('shop') }}" class="btn-dark mt-6 text-xs">EXPLORE THE EDIT</a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-2 sm:gap-x-3 gap-y-7 mt-6">
            @foreach ($products as $product)
                @include('store.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @endif
</div>
@endsection
