@extends('admin.layouts.app')

@section('title', 'Orders')
@section('heading', 'Orders')

@section('content')
<div class="flex flex-wrap gap-2 mb-4 text-xs font-bold uppercase tracking-wide">
    @foreach ($counts as $status => $count)
        <a href="{{ route('admin.orders.index', $status === 'all' ? [] : ['status' => $status]) }}"
           class="px-4 py-2 border {{ request('status', 'all') === $status ? 'bg-ink text-white border-ink' : 'bg-white border-hairline hover:border-black' }}">
            {{ $status }} <span class="ml-1 opacity-70">({{ $count }})</span>
        </a>
    @endforeach
</div>

<div class="bg-white border border-hairline">
    <form method="GET" class="p-4 border-b border-hairline flex flex-wrap gap-2">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Order #, name or email..." class="field h-9 text-xs max-w-xs">
        <input type="date" name="from" value="{{ request('from') }}" class="field h-9 text-xs w-auto">
        <input type="date" name="to" value="{{ request('to') }}" class="field h-9 text-xs w-auto">
        <button type="submit" class="bg-ink text-white px-4 h-9 text-xs font-black uppercase">Search</button>
        <a href="{{ route('admin.orders.index') }}" class="px-2 h-9 flex items-center text-xs underline text-muted">Reset</a>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface text-[10px] font-black uppercase tracking-widest text-muted"><tr>
                <th class="text-left px-5 py-3">Order</th><th class="text-left px-3 py-3">Customer</th>
                <th class="text-left px-3 py-3">Date</th><th class="text-right px-3 py-3">Items</th>
                <th class="text-right px-3 py-3">Total</th><th class="text-left px-3 py-3">Payment</th>
                <th class="text-left px-3 py-3">Status</th><th class="text-right px-5 py-3">Action</th>
            </tr></thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($orders as $o)
                    <tr class="hover:bg-surface">
                        <td class="px-5 py-3 font-black"><a href="{{ route('admin.orders.show', $o) }}" class="hover:underline">{{ $o->order_number }}</a></td>
                        <td class="px-3 py-3"><p class="font-semibold">{{ $o->full_name }}</p><p class="text-muted">{{ $o->email }}</p></td>
                        <td class="px-3 py-3 text-muted">{{ $o->placed_at->format('d M Y, H:i') }}</td>
                        <td class="px-3 py-3 text-right">{{ $o->items_count }}</td>
                        <td class="px-3 py-3 text-right font-black">{{ money($o->total) }}</td>
                        <td class="px-3 py-3 uppercase">{{ $o->payment_method === 'cod' ? 'COD' : 'Card' }}</td>
                        <td class="px-3 py-3"><span class="status-badge status-{{ $o->status }}">{{ ucfirst($o->status) }}</span></td>
                        <td class="px-5 py-3 text-right"><a href="{{ route('admin.orders.show', $o) }}" class="font-bold underline">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-10 text-center text-muted">No orders match your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())<div class="p-4 border-t border-hairline">{{ $orders->links() }}</div>@endif
</div>
@endsection
