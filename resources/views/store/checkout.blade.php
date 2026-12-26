@extends('store.layouts.app')

@section('title', 'Checkout | EDIT. Fashion')
@section('content')
<div class="max-w-[1200px] mx-auto px-4 sm:px-5 pt-6">
    <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">Checkout</h1>
    <p class="text-xs text-muted mt-1">Secure checkout · Free returns within 28 days</p>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid lg:grid-cols-[1fr_380px] gap-8 mt-6 items-start">
        @csrf
        <div class="space-y-8">
            {{-- Contact --}}
            <section class="border-t-2 border-ink pt-4">
                <h2 class="text-lg font-black uppercase tracking-wide mb-4">1. Contact Details</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="field-label">Email Address *</label>
                        <input type="email" name="email" required value="{{ old('email', auth()->user()?->email) }}" class="field">
                        @error('email')<p class="text-xs text-sale mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label">Phone (optional)</label>
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" class="field">
                    </div>
                </div>
                @guest
                    <p class="text-xs text-muted mt-3">Already have an account? <a href="{{ route('login') }}" class="underline font-bold">Sign in</a> for faster checkout.</p>
                @endguest
            </section>

            {{-- Shipping address --}}
            <section class="border-t-2 border-ink pt-4">
                <h2 class="text-lg font-black uppercase tracking-wide mb-4">2. Delivery Address</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="field-label">Full Name *</label>
                        <input type="text" name="full_name" required value="{{ old('full_name', $defaultAddress?->full_name ?? auth()->user()?->name) }}" class="field">
                        @error('full_name')<p class="text-xs text-sale mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label">Address Line 1 *</label>
                        <input type="text" name="line1" required value="{{ old('line1', $defaultAddress?->line1) }}" placeholder="House number and street" class="field">
                        @error('line1')<p class="text-xs text-sale mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label">Address Line 2</label>
                        <input type="text" name="line2" value="{{ old('line2', $defaultAddress?->line2) }}" class="field">
                    </div>
                    <div>
                        <label class="field-label">Town / City *</label>
                        <input type="text" name="city" required value="{{ old('city', $defaultAddress?->city) }}" class="field">
                        @error('city')<p class="text-xs text-sale mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label">County / State</label>
                        <input type="text" name="state" value="{{ old('state', $defaultAddress?->state) }}" class="field">
                    </div>
                    <div>
                        <label class="field-label">Postcode *</label>
                        <input type="text" name="postcode" required value="{{ old('postcode', $defaultAddress?->postcode) }}" class="field">
                        @error('postcode')<p class="text-xs text-sale mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label">Country *</label>
                        <select name="country" class="field">
                            @foreach (['United Kingdom', 'Ireland', 'United States', 'Australia', 'Canada', 'Germany', 'France', 'Netherlands'] as $country)
                                <option value="{{ $country }}" {{ old('country', $defaultAddress?->country ?? 'United Kingdom') === $country ? 'selected' : '' }}>{{ $country }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </section>

            {{-- Delivery method --}}
            <section class="border-t-2 border-ink pt-4">
                <h2 class="text-lg font-black uppercase tracking-wide mb-4">3. Delivery Method</h2>
                <div class="space-y-2" id="delivery-options">
                    <label class="flex items-center justify-between border border-hairline p-4 cursor-pointer has-[:checked]:border-black has-[:checked]:bg-surface">
                        <span class="flex items-center gap-3">
                            <input type="radio" name="delivery_method" value="standard" {{ old('delivery_method', 'standard') === 'standard' ? 'checked' : '' }} data-shipping="{{ $cart->shipping() }}" class="accent-black">
                            <span><strong class="block text-sm uppercase">Standard Delivery</strong><span class="text-xs text-muted">3–5 working days · Free over {{ money(setting('free_shipping_threshold', 40)) }}</span></span>
                        </span>
                        <strong class="text-sm" id="standard-cost">{{ $cart->shipping() == 0 ? 'FREE' : money($cart->shipping()) }}</strong>
                    </label>
                    <label class="flex items-center justify-between border border-hairline p-4 cursor-pointer has-[:checked]:border-black has-[:checked]:bg-surface">
                        <span class="flex items-center gap-3">
                            <input type="radio" name="delivery_method" value="express" {{ old('delivery_method') === 'express' ? 'checked' : '' }} data-shipping="{{ money(setting('express_shipping', 6.99)) }}" class="accent-black">
                            <span><strong class="block text-sm uppercase">Express Delivery</strong><span class="text-xs text-muted">1–2 working days · Tracked</span></span>
                        </span>
                        <strong class="text-sm">{{ money(setting('express_shipping', 6.99)) }}</strong>
                    </label>
                </div>
            </section>

            {{-- Payment --}}
            <section class="border-t-2 border-ink pt-4">
                <h2 class="text-lg font-black uppercase tracking-wide mb-4">4. Payment Method</h2>
                <div class="space-y-2">
                    <label class="flex items-start gap-3 border border-hairline p-4 cursor-pointer has-[:checked]:border-black has-[:checked]:bg-surface">
                        <input type="radio" name="payment_method" value="card" {{ old('payment_method', 'card') === 'card' ? 'checked' : '' }} class="accent-black mt-1">
                        <span><strong class="block text-sm uppercase">Debit / Credit Card</strong><span class="text-xs text-muted">Demo store — no real payment is taken</span></span>
                    </label>
                    <label class="flex items-start gap-3 border border-hairline p-4 cursor-pointer has-[:checked]:border-black has-[:checked]:bg-surface">
                        <input type="radio" name="payment_method" value="cod" {{ old('payment_method') === 'cod' ? 'checked' : '' }} class="accent-black mt-1">
                        <span><strong class="block text-sm uppercase">Cash on Delivery</strong><span class="text-xs text-muted">Pay when your parcel arrives</span></span>
                    </label>
                </div>
            </section>
        </div>

        {{-- Order summary --}}
        <aside class="bg-surface p-5 lg:sticky lg:top-[120px]">
            <h2 class="text-sm font-black uppercase tracking-widest mb-4">Your Order ({{ $cart->count() }})</h2>
            <div class="space-y-3 max-h-80 overflow-y-auto admin-scroll border-b border-hairline pb-4">
                @foreach ($cart->items as $item)
                    <div class="flex gap-3">
                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-14 h-[74px] object-cover bg-white shrink-0">
                        <div class="flex-1 min-w-0 text-xs">
                            <p class="font-black uppercase truncate">{{ $item->product->brand?->name }}</p>
                            <p class="truncate text-muted">{{ $item->product->name }}</p>
                            <p class="text-muted">{{ $item->size ? 'Size: ' . $item->size : 'One size' }} · Qty {{ $item->quantity }}</p>
                        </div>
                        <span class="text-xs font-bold shrink-0">{{ money($item->line_total) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="pt-4" id="checkout-summary"
                 data-subtotal="{{ $cart->subtotal() }}"
                 data-discount="{{ $cart->discount() }}"
                 data-standard-shipping="{{ $cart->shipping() }}"
                 data-express-shipping="{{ setting('express_shipping', 6.99) }}">
                @include('store.partials.cart-summary', ['cart' => $cart])
            </div>
            <button type="submit" class="btn-bag w-full mt-5 text-xs">PLACE ORDER</button>
            <p class="text-[11px] text-muted mt-3 text-center">By placing your order you agree to our terms and conditions.</p>
        </aside>
    </form>
</div>
@endsection
