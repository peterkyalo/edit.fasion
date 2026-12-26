@extends('store.layouts.app')

@section('title', 'Order History | EDIT. Fashion')
@section('content')
<div class="max-w-[1100px] mx-auto px-4 sm:px-5 pt-6">
    <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">Order History</h1>
    <p class="text-sm text-muted mt-1 mb-6">Track and review all your orders.</p>

    @if ($orders->isEmpty())
        <div class="bg-surface p-12 text-center"><p class="text-lg font-black uppercase">No orders yet</p><a href="{{ route('shop') }}" class="btn-dark mt-5 text-xs">START SHOPPING</a></div>
    @else
        <div class="space-y-3">
            @foreach ($orders as $order)
                <a href="{{ route('account.order', $order) }}" class="block border border-hairline hover:border-black p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-3">
                        <div class="flex flex-wrap items-center gap-4 text-sm">
                            <span class="font-black">{{ $order->order_number }}</span>
                            <span class="text-muted">{{ $order->placed_at->format('d M Y') }}</span>
                            <span class="bg-surface px-2 py-0.5 text-[11px] font-black uppercase tracking-wide">{{ $order->status }}</span>
                        </div>
                        <span class="font-black">{{ money($order->total) }}</span>
                    </div>
                    <div class="flex gap-3 pt-3 overflow-x-auto">
                        @foreach ($order->items as $item)
                            <img src="{{ $item->image }}" alt="{{ $item->product_name }}" class="w-14 h-18 object-cover bg-surface shrink-0" style="height:72px">
                        @endforeach
                        <div class="text-xs text-muted self-center ml-2">{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'item' : 'items' }} · View details &rarr;</div>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
