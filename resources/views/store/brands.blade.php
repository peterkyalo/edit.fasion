@extends('store.layouts.app')

@section('title', 'Brands | EDIT. Fashion')
@section('content')
<div class="max-w-[1600px] mx-auto px-4 sm:px-5 pt-6">
    <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">Our Brands</h1>
    <p class="text-sm text-muted mt-1 mb-6">Our own labels and the partner brands we love.</p>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach ($brands as $brand)
            <a href="{{ route('brand', $brand->slug) }}" class="border border-hairline p-6 hover:border-black hover:bg-surface transition-colors group">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-black uppercase tracking-widest">{{ $brand->name }}</h2>
                    <span class="text-xs font-bold uppercase text-muted group-hover:text-black">{{ $brand->products_count }} items &rarr;</span>
                </div>
                <p class="text-[13px] text-muted mt-2">{{ $brand->description }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
