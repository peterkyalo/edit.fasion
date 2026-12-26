@extends('admin.layouts.app')

@section('title', 'M-Pesa Configuration')
@section('heading', 'M-Pesa Configuration')

@section('content')
@php
    $mode = old('mpesa_mode', $settings['mpesa_mode'] ?? 'demo');
    $environment = old('mpesa_env', $settings['mpesa_env'] ?? 'sandbox');
    $callbackUrl = filled($settings['mpesa_callback_url'] ?? null) ? $settings['mpesa_callback_url'] : route('mpesa.callback');
@endphp
<form action="{{ route('admin.mpesa.update') }}" method="POST" class="max-w-[980px] space-y-5">
    @csrf
    <div class="bg-white border border-hairline p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-4">
            <div>
                <h2 class="text-sm font-black uppercase tracking-widest">M-Pesa Gateway</h2>
                <p class="text-xs text-muted mt-1">Configure Safaricom Daraja STK Push for checkout.</p>
            </div>
            <span class="status-badge {{ $mode === 'live' ? 'status-shipped' : 'status-pending' }}">
                {{ $mode === 'live' ? 'Live gateway' : 'Demo gateway' }}
            </span>
        </div>

        <div class="grid sm:grid-cols-2 gap-5 mt-5">
            <div>
                <label class="field-label" for="mpesa_mode">Gateway mode</label>
                <select id="mpesa_mode" name="mpesa_mode" class="field">
                    <option value="demo" {{ $mode === 'demo' ? 'selected' : '' }}>Demo — simulated payment</option>
                    <option value="live" {{ $mode === 'live' ? 'selected' : '' }}>Live — Safaricom Daraja</option>
                </select>
                <p class="text-[11px] text-muted mt-1.5">Demo mode lets you test checkout without Daraja credentials.</p>
            </div>
            <div>
                <label class="field-label" for="mpesa_env">Daraja environment</label>
                <select id="mpesa_env" name="mpesa_env" class="field">
                    <option value="sandbox" {{ $environment === 'sandbox' ? 'selected' : '' }}>Sandbox / Test</option>
                    <option value="live" {{ $environment === 'live' ? 'selected' : '' }}>Production / Live</option>
                </select>
            </div>
        </div>
    </div>

    <div class="bg-white border border-hairline p-5 sm:p-6">
        <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Merchant details</h2>
        <div class="grid sm:grid-cols-2 gap-5 mt-5">
            <div>
                <label class="field-label" for="mpesa_shortcode">Business shortcode</label>
                <input id="mpesa_shortcode" type="text" inputmode="numeric" name="mpesa_shortcode" value="{{ old('mpesa_shortcode', $settings['mpesa_shortcode'] ?? '174379') }}" class="field">
                <p class="text-[11px] text-muted mt-1.5">Paybill or till number used for the payment.</p>
            </div>
            <div>
                <label class="field-label" for="mpesa_transaction_type">Transaction type</label>
                <select id="mpesa_transaction_type" name="mpesa_transaction_type" class="field">
                    <option value="CustomerPayBillOnline" {{ old('mpesa_transaction_type', $settings['mpesa_transaction_type'] ?? 'CustomerPayBillOnline') === 'CustomerPayBillOnline' ? 'selected' : '' }}>Paybill — CustomerPayBillOnline</option>
                    <option value="CustomerBuyGoodsOnline" {{ old('mpesa_transaction_type', $settings['mpesa_transaction_type'] ?? 'CustomerPayBillOnline') === 'CustomerBuyGoodsOnline' ? 'selected' : '' }}>Buy Goods / Till — CustomerBuyGoodsOnline</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="field-label" for="mpesa_callback_url">Callback URL <span class="normal-case font-normal">(optional)</span></label>
                <input id="mpesa_callback_url" type="url" name="mpesa_callback_url" value="{{ old('mpesa_callback_url', $settings['mpesa_callback_url'] ?? '') }}" placeholder="{{ route('mpesa.callback') }}" class="field">
                <p class="text-[11px] text-muted mt-1.5 break-all">Daraja callback: <strong>{{ $callbackUrl }}</strong></p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-hairline p-5 sm:p-6">
        <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Daraja credentials</h2>
        <p class="text-xs text-muted mt-3">Credentials are stored securely. Leave a saved secret blank to keep its current value.</p>
        <div class="grid sm:grid-cols-2 gap-5 mt-5">
            <div class="sm:col-span-2">
                <label class="field-label" for="mpesa_consumer_key">Consumer key</label>
                <div class="relative">
                    <input id="mpesa_consumer_key" type="password" name="mpesa_consumer_key" value="{{ old('mpesa_consumer_key', $settings['mpesa_consumer_key'] ?? '') }}" placeholder="Enter Daraja consumer key" class="field pr-12" autocomplete="off">
                    <button type="button" class="credential-toggle absolute right-1.5 top-1/2 -translate-y-1/2 h-8 px-2 text-[10px] font-bold uppercase bg-white" data-target="mpesa_consumer_key" aria-label="Show consumer key">Show</button>
                </div>
            </div>
            <div>
                <label class="field-label" for="mpesa_consumer_secret">Consumer secret</label>
                <div class="relative">
                    <input id="mpesa_consumer_secret" type="password" name="mpesa_consumer_secret" value="{{ old('mpesa_consumer_secret', $settings['mpesa_consumer_secret'] ?? '') }}" placeholder="Enter Daraja consumer secret" class="field pr-12" autocomplete="off">
                    <button type="button" class="credential-toggle absolute right-1.5 top-1/2 -translate-y-1/2 h-8 px-2 text-[10px] font-bold uppercase bg-white" data-target="mpesa_consumer_secret" aria-label="Show consumer secret">Show</button>
                </div>
            </div>
            <div>
                <label class="field-label" for="mpesa_passkey">Lipa Na M-Pesa passkey</label>
                <div class="relative">
                    <input id="mpesa_passkey" type="password" name="mpesa_passkey" value="{{ old('mpesa_passkey', $settings['mpesa_passkey'] ?? '') }}" placeholder="Enter Daraja passkey" class="field pr-12" autocomplete="off">
                    <button type="button" class="credential-toggle absolute right-1.5 top-1/2 -translate-y-1/2 h-8 px-2 text-[10px] font-bold uppercase bg-white" data-target="mpesa_passkey" aria-label="Show passkey">Show</button>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="btn-bag text-xs px-6">SAVE M-PESA CONFIGURATION</button>
    </div>
</form>

<script>
document.querySelectorAll('.credential-toggle').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.target);
        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        button.textContent = reveal ? 'Hide' : 'Show';
        button.setAttribute('aria-label', `${reveal ? 'Hide' : 'Show'} ${button.dataset.target.replace('mpesa_', '').replaceAll('_', ' ')}`);
    });
});
</script>
@endsection
