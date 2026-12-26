@extends('admin.layouts.app')

@section('title', $customer->name)
@section('heading', 'Customer Profile')

@section('content')
<a href="{{ route('admin.customers.index') }}" class="text-xs font-bold uppercase underline inline-block mb-4">&larr; Back to customers</a>

<div class="grid lg:grid-cols-[320px_1fr] gap-5 items-start">
    <div class="bg-white border border-hairline p-5">
        <div class="flex items-center gap-3">
            <span class="w-12 h-12 bg-ink text-lime flex items-center justify-center text-sm font-black">{{ $customer->initials }}</span>
            <div><h2 class="text-base font-black uppercase">{{ $customer->name }}</h2><p class="text-xs text-muted">{{ $customer->email }}</p></div>
        </div>
        <div class="border-t border-hairline mt-5 pt-4 space-y-2 text-xs">
            <p><span class="text-muted">Phone:</span> <strong>{{ $customer->phone ?: '—' }}</strong></p>
            <p><span class="text-muted">Joined:</span> <strong>{{ $customer->created_at->format('d M Y') }}</strong></p>
            <p><span class="text-muted">Orders:</span> <strong>{{ $customer->orders->count() }}</strong></p>
            <p><span class="text-muted">Total Spent:</span> <strong>{{ money($customer->orders->whereNotIn('status', ['cancelled', 'refunded'])->sum('total')) }}</strong></p>
        </div>
        <div class="border-t border-hairline mt-5 pt-4">
            <p class="field-label">Saved Addresses</p>
            @forelse ($customer->addresses as $a)
                <div class="bg-surface p-3 mb-2 text-xs">
                    <p class="font-bold uppercase text-[10px] mb-1">{{ $a->label }} @if ($a->is_default)<span class="text-bag">DEFAULT</span>@endif</p>
                    <p>{{ $a->full_name }}</p>
                    <p class="text-muted">{{ $a->line1 }}, {{ $a->city }} {{ $a->postcode }}</p>
                </div>
            @empty
                <p class="text-xs text-muted">None saved.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white border border-hairline">
        <div class="px-5 py-4 border-b border-hairline"><h2 class="text-xs font-black uppercase tracking-widest">Order History</h2></div>
        <div class="divide-y divide-hairline">
            @forelse ($customer->orders as $o)
                <div class="px-5 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div><a href="{{ route('admin.orders.show', $o) }}" class="font-black underline">{{ $o->order_number }}</a><p class="text-muted">{{ $o->placed_at->format('d M Y') }} · {{ $o->items->count() }} items</p></div>
                    <div class="flex items-center gap-4"><span class="status-badge status-{{ $o->status }}">{{ ucfirst($o->status) }}</span><strong>{{ money($o->total) }}</strong></div>
                </div>
            @empty
                <p class="p-6 text-xs text-muted">This customer has not placed any orders.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
