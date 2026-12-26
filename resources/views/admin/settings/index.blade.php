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

</form>
@endsection
