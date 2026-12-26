@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
{{-- KPI Cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
    <div class="bg-white border border-hairline p-5">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-black uppercase tracking-widest text-muted">Total Revenue</p>
            <span class="w-8 h-8 bg-[#e8f7ee] text-bag flex items-center justify-center font-black text-[11px]">KSh</span>
        </div>
        <p class="text-2xl sm:text-3xl font-black tracking-tight mt-3">{{ money($stats['revenue']) }}</p>
        <p class="text-[11px] mt-2 font-bold {{ $stats['revenue_change'] >= 0 ? 'text-bag' : 'text-sale' }}">
            {{ $stats['revenue_change'] >= 0 ? '&#9650;' : '&#9660;' }} {{ abs($stats['revenue_change']) }}% <span class="text-muted font-normal">vs previous 7 days</span>
        </p>
    </div>
    <div class="bg-white border border-hairline p-5">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-black uppercase tracking-widest text-muted">Total Orders</p>
            <span class="w-8 h-8 bg-surface text-ink flex items-center justify-center font-black text-sm">#</span>
        </div>
        <p class="text-2xl sm:text-3xl font-black tracking-tight mt-3">{{ number_format($stats['orders']) }}</p>
        <p class="text-[11px] mt-2 font-bold {{ $stats['orders_change'] >= 0 ? 'text-bag' : 'text-sale' }}">
            {{ $stats['orders_change'] >= 0 ? '&#9650;' : '&#9660;' }} {{ abs($stats['orders_change']) }}% <span class="text-muted font-normal">vs previous 7 days</span>
        </p>
    </div>
    <div class="bg-white border border-hairline p-5">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-black uppercase tracking-widest text-muted">Products</p>
            <span class="w-8 h-8 bg-surface text-ink flex items-center justify-center font-black text-sm">P</span>
        </div>
        <p class="text-2xl sm:text-3xl font-black tracking-tight mt-3">{{ number_format($stats['products']) }}</p>
        <p class="text-[11px] mt-2 text-muted">{{ $stats['categories'] }} categories · {{ $stats['low_stock_count'] }} low-stock sizes</p>
    </div>
    <div class="bg-white border border-hairline p-5">
        <div class="flex items-start justify-between">
            <p class="text-[11px] font-black uppercase tracking-widest text-muted">Customers</p>
            <span class="w-8 h-8 bg-surface text-ink flex items-center justify-center font-black text-sm">U</span>
        </div>
        <p class="text-2xl sm:text-3xl font-black tracking-tight mt-3">{{ number_format($stats['customers']) }}</p>
        <p class="text-[11px] mt-2 text-muted">Avg. order value <strong class="text-ink">{{ money($stats['avg_order']) }}</strong></p>
    </div>
</div>

{{-- Alert strip --}}
@if ($stats['pending_orders'] > 0 || $stats['low_stock_count'] > 0)
    <div class="flex flex-wrap gap-3 mt-4">
        @if ($stats['pending_orders'] > 0)
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="bg-lime text-black px-4 py-2.5 text-xs font-black uppercase tracking-wide hover:brightness-95">
                {{ $stats['pending_orders'] }} Pending {{ $stats['pending_orders'] === 1 ? 'Order' : 'Orders' }} &rarr;
            </a>
        @endif
        @if ($stats['low_stock_count'] > 0)
            <a href="{{ route('admin.products.index') }}" class="bg-white border border-hairline px-4 py-2.5 text-xs font-black uppercase tracking-wide hover:border-black">
                {{ $stats['low_stock_count'] }} Low Stock Variants &rarr;
            </a>
        @endif
    </div>
@endif

{{-- Revenue chart + status --}}
<div class="grid lg:grid-cols-[1fr_300px] gap-4 mt-5">
    <div class="bg-white border border-hairline p-5 sm:p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-sm font-black uppercase tracking-widest">Revenue &amp; Orders</h2>
                <p class="text-xs text-muted mt-0.5">Last 30 days</p>
            </div>
            <div class="flex items-center gap-4 text-[11px] font-bold uppercase">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 bg-ink inline-block"></span> Revenue</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 bg-bag inline-block"></span> Orders</span>
            </div>
        </div>
        <div class="relative h-[230px]">
            <canvas id="revenue-chart" data-chart='@json($chart)' class="w-full h-full"></canvas>
        </div>
    </div>
    <div class="bg-white border border-hairline p-5 sm:p-6">
        <h2 class="text-sm font-black uppercase tracking-widest mb-5">Order Status</h2>
        <div class="space-y-4">
            @php
                $statusColors = ['pending' => '#d99b00', 'processing' => '#27455c', 'shipped' => '#018849', 'delivered' => '#2d2d2d', 'cancelled' => '#d01345', 'refunded' => '#999999'];
                $totalStatuses = max(1, array_sum($statusCounts));
            @endphp
            @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $status)
                @php $count = $statusCounts[$status] ?? 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1.5">
                        <span class="font-bold uppercase tracking-wide">{{ $status }}</span>
                        <span class="font-black">{{ $count }}</span>
                    </div>
                    <div class="h-2 bg-surface"><div class="h-full" style="width:{{ round(($count / $totalStatuses) * 100) }}%;background:{{ $statusColors[$status] }}"></div></div>
                </div>
            @endforeach
        </div>
        <a href="{{ route('admin.orders.index') }}" class="block text-center text-xs font-black uppercase tracking-wide border border-ink py-2.5 mt-6 hover:bg-ink hover:text-white transition-colors">Manage Orders</a>
    </div>
</div>

{{-- Recent orders + top products --}}
<div class="grid lg:grid-cols-[1.3fr_1fr] gap-4 mt-4">
    <div class="bg-white border border-hairline">
        <div class="flex items-center justify-between px-5 py-4 border-b border-hairline">
            <h2 class="text-sm font-black uppercase tracking-widest">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold uppercase underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-surface text-[10px] font-black uppercase tracking-widest text-muted"><tr>
                    <th class="text-left px-5 py-3">Order</th><th class="text-left px-3 py-3">Customer</th>
                    <th class="text-left px-3 py-3">Date</th><th class="text-right px-3 py-3">Items</th>
                    <th class="text-right px-3 py-3">Total</th><th class="text-left px-5 py-3">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-hairline">
                    @foreach ($recentOrders as $order)
                        <tr class="hover:bg-surface">
                            <td class="px-5 py-3 font-black"><a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a></td>
                            <td class="px-3 py-3"><p class="font-semibold">{{ $order->full_name }}</p><p class="text-muted">{{ $order->email }}</p></td>
                            <td class="px-3 py-3 text-muted">{{ $order->placed_at->format('d M Y') }}</td>
                            <td class="px-3 py-3 text-right">{{ $order->items_count }}</td>
                            <td class="px-3 py-3 text-right font-black">{{ money($order->total) }}</td>
                            <td class="px-5 py-3"><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-hairline">
        <div class="flex items-center justify-between px-5 py-4 border-b border-hairline">
            <h2 class="text-sm font-black uppercase tracking-widest">Best Sellers</h2>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold uppercase underline">Products</a>
        </div>
        <div class="divide-y divide-hairline">
            @foreach ($topProducts as $tp)
                <div class="px-5 py-3 flex items-center gap-3">
                    <img src="{{ image_url($tp->image) }}" alt="" class="w-11 h-14 object-cover bg-surface shrink-0">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold truncate">{{ $tp->product_name }}</p>
                        <p class="text-[11px] text-muted">{{ $tp->units_sold }} units sold</p>
                    </div>
                    <span class="text-xs font-black">{{ money($tp->revenue) }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Low stock + category sales --}}
<div class="grid lg:grid-cols-2 gap-4 mt-4">
    <div class="bg-white border border-hairline">
        <div class="px-5 py-4 border-b border-hairline"><h2 class="text-sm font-black uppercase tracking-widest">Low Stock Alerts</h2></div>
        <div class="divide-y divide-hairline">
            @forelse ($lowStock as $v)
                <div class="px-5 py-3 flex items-center gap-3 text-xs">
                    <img src="{{ $v->product->image_url }}" alt="" class="w-10 h-12 object-cover bg-surface shrink-0">
                    <div class="min-w-0 flex-1"><p class="font-semibold truncate">{{ $v->product->name }}</p><p class="text-muted">Size {{ $v->size }} · {{ $v->product->brand?->name }}</p></div>
                    <span class="font-black {{ $v->stock === 0 ? 'text-sale' : 'text-[#b57b00]' }}">{{ $v->stock }} left</span>
                </div>
            @empty
                <p class="p-5 text-xs text-muted">All sizes are well stocked.</p>
            @endforelse
        </div>
    </div>
    <div class="bg-white border border-hairline">
        <div class="px-5 py-4 border-b border-hairline"><h2 class="text-sm font-black uppercase tracking-widest">Sales by Category</h2></div>
        <div class="p-5 space-y-4">
            @php $maxCat = max(1, $categorySales->max('revenue')); @endphp
            @forelse ($categorySales as $cs)
                <div>
                    <div class="flex justify-between text-xs mb-1.5"><span class="font-bold">{{ $cs->name }}</span><span class="font-black">{{ money($cs->revenue) }} <span class="text-muted font-normal">({{ $cs->units }})</span></span></div>
                    <div class="h-2 bg-surface"><div class="h-full bg-ink" style="width:{{ round(($cs->revenue / $maxCat) * 100) }}%"></div></div>
                </div>
            @empty
                <p class="text-xs text-muted">No sales data yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
