@extends('admin.layouts.app')

@section('title', $order->order_number)
@section('heading', 'Order ' . $order->order_number)

@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-xs font-bold uppercase underline inline-block mb-4">&larr; Back to orders</a>

<div class="grid lg:grid-cols-[1fr_360px] gap-5 items-start">
    <div class="space-y-5">
        {{-- Status timeline --}}
        <div class="bg-white border border-hairline p-5">
            <h2 class="text-xs font-black uppercase tracking-widest mb-5">Fulfilment Progress</h2>
            <div class="flex items-center justify-between relative">
                <div class="absolute left-0 right-0 top-[15px] h-0.5 bg-hairline"></div>
                @foreach ($timeline as $i => $step)
                    @php $done = array_search($order->status, $timeline) !== false && $i <= array_search($order->status, $timeline); @endphp
                    <div class="relative z-10 flex flex-col items-center flex-1 text-center">
                        <span class="w-8 h-8 flex items-center justify-center text-xs font-black {{ $done ? 'bg-bag text-white' : 'bg-surface text-muted border border-hairline' }}">{{ $done ? '✓' : $i + 1 }}</span>
                        <span class="text-[11px] font-bold uppercase mt-2 {{ $done ? 'text-ink' : 'text-muted' }}">{{ $step }}</span>
                    </div>
                @endforeach
            </div>
            @if (in_array($order->status, ['cancelled', 'refunded']))
                <p class="bg-[#fdeaf0] text-sale p-3 text-xs font-black uppercase mt-4">This order is {{ $order->status }}</p>
            @endif
        </div>

        {{-- Items --}}
        <div class="bg-white border border-hairline">
            <div class="px-5 py-4 border-b border-hairline"><h2 class="text-xs font-black uppercase tracking-widest">Items ({{ $order->items->count() }})</h2></div>
            <div class="divide-y divide-hairline">
                @foreach ($order->items as $item)
                    <div class="p-4 flex items-center gap-4 text-xs">
                        <img src="{{ $item->image }}" alt="" class="w-16 h-20 object-cover bg-surface shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="font-black uppercase text-[11px]">{{ $item->brand_name }}</p>
                            <p class="font-semibold text-sm truncate">{{ $item->product_name }}</p>
                            <p class="text-muted mt-0.5">{{ $item->colour }} · Size {{ $item->size }} · Qty {{ $item->quantity }} · {{ money($item->price) }} each</p>
                            @if ($item->product)<a href="{{ route('admin.products.edit', $item->product) }}" class="text-[11px] underline mt-1 inline-block">Edit product</a>@endif
                        </div>
                        <span class="font-black text-sm">{{ money($item->line_total) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="p-5 border-t border-hairline max-w-xs ml-auto space-y-2 text-xs">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
                @if ($order->discount > 0)<div class="flex justify-between text-bag"><span>Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span><span>-{{ money($order->discount) }}</span></div>@endif
                <div class="flex justify-between"><span>Delivery ({{ $order->delivery_method }})</span><span>{{ $order->shipping == 0 ? 'FREE' : money($order->shipping) }}</span></div>
                <div class="flex justify-between font-black text-base border-t border-hairline pt-2"><span>Total</span><span>{{ money($order->total) }}</span></div>
            </div>
        </div>
    </div>

    <div class="space-y-5">
        {{-- Update form --}}
        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="bg-white border border-hairline p-5 space-y-4">
            @csrf @method('PUT')
            <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Update Order</h2>
            <div><label class="field-label">Status</label><select name="status" class="field">
                @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'] as $s)
                    <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
            <div><label class="field-label">Tracking Number</label><input type="text" name="tracking_number" value="{{ $order->tracking_number }}" class="field"></div>
            <div><label class="field-label">Internal Notes</label><textarea name="admin_notes" rows="3" class="field h-auto py-2">{{ $order->admin_notes }}</textarea></div>
            <button type="submit" class="btn-bag w-full text-xs">SAVE ORDER</button>
            <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn-outline w-full text-xs">PRINT INVOICE</a>
        </form>

        {{-- Customer & shipping --}}
        <div class="bg-white border border-hairline p-5 space-y-4 text-xs">
            <div>
                <p class="field-label">Customer</p>
                <p class="font-bold text-sm">{{ $order->full_name }}</p>
                <p>{{ $order->email }}</p>
                @if ($order->phone)<p>{{ $order->phone }}</p>@endif
                @if ($order->user)<a href="{{ route('admin.customers.show', $order->user) }}" class="underline font-bold mt-1 inline-block">View customer profile &rarr;</a>@endif
            </div>
            <div class="border-t border-hairline pt-4">
                <p class="field-label">Shipping Address</p>
                <p>{{ $order->shipping_address['line1'] ?? '' }}{{ ! empty($order->shipping_address['line2']) ? ', ' . $order->shipping_address['line2'] : '' }}</p>
                <p>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['postcode'] ?? '' }}</p>
                <p>{{ $order->shipping_address['country'] ?? '' }}</p>
            </div>
            <div class="border-t border-hairline pt-4 space-y-1">
                <p class="field-label">Meta</p>
                <p>Placed: {{ $order->placed_at->format('d M Y, H:i') }}</p>
                <p>Payment: <strong class="uppercase">{{ $order->payment_method }}</strong></p>
                <p>Delivery: <strong class="uppercase">{{ $order->delivery_method }}</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection
