@extends('store.layouts.app')

@section('title', 'My Account | EDIT. Fashion')
@section('content')
<div class="max-w-[1200px] mx-auto px-4 sm:px-5 pt-6">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">Hi, {{ explode(' ', $user->name)[0] }}</h1>
            <p class="text-sm text-muted mt-0.5">{{ $user->email }}</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn-outline h-9 text-xs">SIGN OUT</button></form>
    </div>

    <div class="grid md:grid-cols-[220px_1fr] gap-8 mt-6">
        <nav class="space-y-1 text-sm font-bold uppercase tracking-wide">
            <a href="{{ route('account.index') }}" class="block bg-ink text-white px-4 py-3">My Details</a>
            <a href="{{ route('account.orders') }}" class="block px-4 py-3 border border-hairline hover:border-black">Order History</a>
            <a href="{{ route('wishlist.index') }}" class="block px-4 py-3 border border-hairline hover:border-black">Saved Items</a>
            <a href="{{ route('bag.index') }}" class="block px-4 py-3 border border-hairline hover:border-black">Shopping Bag</a>
            @if ($user->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 bg-lime text-black">Admin Dashboard</a>
            @endif
        </nav>

        <div class="space-y-8">
            <section>
                <h2 class="text-lg font-black uppercase tracking-wide mb-4">Personal Details</h2>
                <form action="{{ route('account.profile') }}" method="POST" class="grid sm:grid-cols-2 gap-4 max-w-xl">
                    @csrf
                    <div><label class="field-label">Full Name</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="field"></div>
                    <div><label class="field-label">Phone</label><input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="field"></div>
                    <div class="sm:col-span-2"><label class="field-label">Email</label><input type="email" value="{{ $user->email }}" disabled class="field bg-surface text-muted"></div>
                    <button type="submit" class="btn-dark w-fit text-xs">SAVE CHANGES</button>
                </form>
            </section>

            <section>
                <h2 class="text-lg font-black uppercase tracking-wide mb-4">Saved Addresses</h2>
                <div class="grid sm:grid-cols-2 gap-3 mb-5">
                    @forelse ($addresses as $address)
                        <div class="border border-hairline p-4 text-sm">
                            <p class="text-xs font-black uppercase tracking-wide mb-1">{{ $address->label }} @if ($address->is_default)<span class="text-bag ml-2">DEFAULT</span>@endif</p>
                            <p class="font-bold">{{ $address->full_name }}</p>
                            <p class="text-muted">{{ $address->line1 }}{{ $address->line2 ? ', ' . $address->line2 : '' }}</p>
                            <p class="text-muted">{{ $address->city }}, {{ $address->postcode }}</p>
                            <p class="text-muted">{{ $address->country }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-muted">No saved addresses yet.</p>
                    @endforelse
                </div>
                <details class="border border-hairline p-4">
                    <summary class="text-xs font-black uppercase tracking-wide cursor-pointer">Add New Address</summary>
                    <form action="{{ route('account.address') }}" method="POST" class="grid sm:grid-cols-2 gap-3 mt-4">
                        @csrf
                        <div><label class="field-label">Label</label><input name="label" value="Home" required class="field h-9"></div>
                        <div><label class="field-label">Full Name</label><input name="full_name" value="{{ $user->name }}" required class="field h-9"></div>
                        <div class="sm:col-span-2"><label class="field-label">Address Line 1</label><input name="line1" required class="field h-9"></div>
                        <div class="sm:col-span-2"><label class="field-label">Address Line 2</label><input name="line2" class="field h-9"></div>
                        <div><label class="field-label">City</label><input name="city" required class="field h-9"></div>
                        <div><label class="field-label">County / State</label><input name="state" class="field h-9"></div>
                        <div><label class="field-label">Postcode</label><input name="postcode" required class="field h-9"></div>
                        <div><label class="field-label">Country</label><input name="country" value="United Kingdom" required class="field h-9"></div>
                        <button type="submit" class="btn-dark w-fit h-9 text-xs">SAVE ADDRESS</button>
                    </form>
                </details>
            </section>

            <section>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-black uppercase tracking-wide">Recent Orders</h2>
                    <a href="{{ route('account.orders') }}" class="text-xs font-bold uppercase underline">View All</a>
                </div>
                @forelse ($recentOrders as $order)
                    <a href="{{ route('account.order', $order) }}" class="flex items-center justify-between border border-hairline p-4 hover:border-black mb-2 text-sm">
                        <div><p class="font-black">{{ $order->order_number }}</p><p class="text-xs text-muted">{{ $order->placed_at->format('d M Y') }} · {{ $order->items_count }} items</p></div>
                        <div class="text-right"><p class="font-bold">{{ money($order->total) }}</p><p class="text-xs uppercase font-black text-bag">{{ $order->status }}</p></div>
                    </a>
                @empty
                    <p class="text-sm text-muted">No orders yet.</p>
                @endforelse
            </section>
        </div>
    </div>
</div>
@endsection
