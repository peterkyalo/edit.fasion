@extends('admin.layouts.app')

@section('title', 'Settings')
@section('heading', 'Store Settings')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="grid lg:grid-cols-2 gap-5 items-start">
    @csrf
    <div class="bg-white border border-hairline p-6 space-y-4">
        <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Branding &amp; Promo</h2>
        <div><label class="field-label">Store Name</label><input type="text" name="store_name" value="{{ old('store_name', $settings['store_name'] ?? 'EDIT.') }}" required class="field"></div>
        <div><label class="field-label">Top Promo Bar Message</label><input type="text" name="promo_bar_text" value="{{ old('promo_bar_text', $settings['promo_bar_text'] ?? '') }}" class="field"></div>
        <div><label class="field-label">Contact Email</label><input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required class="field"></div>
        <div><label class="field-label">Contact Phone</label><input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" class="field"></div>
    </div>
    <div class="bg-white border border-hairline p-6 space-y-4">
        <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Delivery &amp; Currency</h2>
        <div><label class="field-label">Currency</label><select name="currency" class="field">
            @foreach (['KES' => 'Kenyan Shilling (KSh)', 'GBP' => 'British Pound (£)', 'USD' => 'US Dollar ($)'] as $code => $label)
                <option value="{{ $code }}" {{ old('currency', $settings['currency'] ?? 'KES') === $code ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select></div>
        <div><label class="field-label">Free Shipping Threshold (KSh)</label><input type="number" step="0.01" min="0" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold'] ?? 5000) }}" required class="field"></div>
        <div><label class="field-label">Standard Shipping (KSh)</label><input type="number" step="0.01" min="0" name="standard_shipping" value="{{ old('standard_shipping', $settings['standard_shipping'] ?? 350) }}" required class="field"></div>
        <div><label class="field-label">Express Shipping (KSh)</label><input type="number" step="0.01" min="0" name="express_shipping" value="{{ old('express_shipping', $settings['express_shipping'] ?? 750) }}" required class="field"></div>
        <button type="submit" class="btn-bag w-full text-xs mt-4">SAVE SETTINGS</button>
    </div>

    {{-- M-Pesa gateway --}}
    <div class="bg-white border border-hairline p-6 space-y-4 lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline pb-3">
            <h2 class="text-xs font-black uppercase tracking-widest">M-Pesa STK Push Gateway</h2>
            @php $mpesaMode = old('mpesa_mode', $settings['mpesa_mode'] ?? 'demo'); @endphp
            <span class="status-badge {{ $mpesaMode === 'live' ? 'status-shipped' : 'status-pending' }}">
                {{ $mpesaMode === 'live' ? 'LIVE DARAJA API' : 'DEMO MODE' }}
            </span>
        </div>
        <p class="text-xs text-muted">In <strong>Demo mode</strong>, customers get a simulated STK Push prompt and can confirm payment without Safaricom credentials. Switch to <strong>Live</strong> once your Daraja API credentials are added.</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div><label class="field-label">Gateway Mode</label><select name="mpesa_mode" class="field">
                <option value="demo" {{ $mpesaMode === 'demo' ? 'selected' : '' }}>Demo (simulated STK Push)</option>
                <option value="live" {{ $mpesaMode === 'live' ? 'selected' : '' }}>Live (Safaricom Daraja)</option>
            </select></div>
            <div><label class="field-label">Daraja Environment</label><select name="mpesa_env" class="field">
                <option value="sandbox" {{ old('mpesa_env', $settings['mpesa_env'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                <option value="live" {{ old('mpesa_env', $settings['mpesa_env'] ?? 'sandbox') === 'live' ? 'selected' : '' }}>Production</option>
            </select></div>
            <div><label class="field-label">Business Shortcode</label><input type="text" name="mpesa_shortcode" value="{{ old('mpesa_shortcode', $settings['mpesa_shortcode'] ?? '174379') }}" class="field"></div>
            <div><label class="field-label">Transaction Type</label><select name="mpesa_transaction_type" class="field">
                <option value="CustomerPayBillOnline" {{ old('mpesa_transaction_type', $settings['mpesa_transaction_type'] ?? 'CustomerPayBillOnline') === 'CustomerPayBillOnline' ? 'selected' : '' }}>Paybill (CustomerPayBillOnline)</option>
                <option value="CustomerBuyGoodsOnline" {{ old('mpesa_transaction_type', $settings['mpesa_transaction_type'] ?? 'CustomerPayBillOnline') === 'CustomerBuyGoodsOnline' ? 'selected' : '' }}>Buy Goods / Till (CustomerBuyGoodsOnline)</option>
            </select></div>
            <div class="sm:col-span-2 lg:col-span-3"><label class="field-label">Callback URL <span class="normal-case font-normal">(optional; leave blank to use the generated site URL)</span></label><input type="url" name="mpesa_callback_url" value="{{ old('mpesa_callback_url', $settings['mpesa_callback_url'] ?? '') }}" placeholder="{{ route('mpesa.callback') }}" class="field"></div>
            <div><label class="field-label">Consumer Key</label><input type="text" name="mpesa_consumer_key" value="{{ old('mpesa_consumer_key') }}" placeholder="{{ filled($settings['mpesa_consumer_key'] ?? null) ? 'Saved — leave blank to keep' : '' }}" class="field" autocomplete="off"></div>
            <div><label class="field-label">Consumer Secret</label><input type="password" name="mpesa_consumer_secret" value="{{ old('mpesa_consumer_secret') }}" placeholder="{{ filled($settings['mpesa_consumer_secret'] ?? null) ? 'Saved — leave blank to keep' : '' }}" class="field" autocomplete="off"></div>
            <div><label class="field-label">Lipa Na M-Pesa Passkey</label><input type="password" name="mpesa_passkey" value="{{ old('mpesa_passkey') }}" placeholder="{{ filled($settings['mpesa_passkey'] ?? null) ? 'Saved — leave blank to keep' : '' }}" class="field" autocomplete="off"></div>
        </div>
        <p class="text-[11px] text-muted">Callback URL registered with Daraja: <code class="bg-surface px-2 py-1 text-ink break-all">{{ filled($settings['mpesa_callback_url'] ?? null) ? $settings['mpesa_callback_url'] : route('mpesa.callback') }}</code></p>
        <button type="submit" class="btn-bag text-xs">SAVE ALL SETTINGS</button>
    </div>
</form>
@endsection
