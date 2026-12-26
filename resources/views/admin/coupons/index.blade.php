@extends('admin.layouts.app')

@section('title', 'Promo Codes')
@section('heading', 'Promo Codes')

@section('content')
@php
    $createFields = [
        ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
        ['name' => 'type', 'label' => 'Discount Type', 'type' => 'select', 'options' => ['percent' => 'Percentage (%)', 'fixed' => 'Fixed Amount (KSh)']],
        ['name' => 'value', 'label' => 'Value', 'type' => 'number', 'step' => '0.01', 'required' => true],
        ['name' => 'min_amount', 'label' => 'Minimum Spend (KSh)', 'type' => 'number', 'step' => '0.01', 'value' => 0],
        ['name' => 'max_uses', 'label' => 'Max Uses (blank = unlimited)', 'type' => 'number'],
        ['name' => 'expires_at', 'label' => 'Expiry Date', 'type' => 'date'],
        ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => true],
    ];
    $createConfig = ['title' => 'Add Promo Code', 'action' => route('admin.coupons.store'), 'method' => 'POST', 'fields' => $createFields];
@endphp
<div class="bg-white border border-hairline">
    <div class="p-4 border-b border-hairline flex items-center justify-between gap-3">
        <p class="text-xs text-muted">Create percentage or fixed-value discount codes for storefront promotions.</p>
        <button type="button" class="btn-bag h-9 text-xs px-4" data-modal-form='@json($createConfig)'>+ Add Code</button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface text-[10px] font-black uppercase tracking-widest text-muted"><tr>
                <th class="text-left px-5 py-3">Code</th><th class="text-left px-3 py-3">Discount</th>
                <th class="text-right px-3 py-3">Min Spend</th><th class="text-right px-3 py-3">Uses</th>
                <th class="text-left px-3 py-3">Expires</th><th class="text-left px-3 py-3">Status</th>
                <th class="text-right px-5 py-3">Actions</th>
            </tr></thead>
            <tbody class="divide-y divide-hairline">
                @foreach ($coupons as $c)
                    @php
                        $editFields = [
                            ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'value' => $c->code, 'required' => true],
                            ['name' => 'type', 'label' => 'Discount Type', 'type' => 'select', 'value' => $c->type, 'options' => ['percent' => 'Percentage (%)', 'fixed' => 'Fixed Amount (KSh)']],
                            ['name' => 'value', 'label' => 'Value', 'type' => 'number', 'step' => '0.01', 'value' => $c->value, 'required' => true],
                            ['name' => 'min_amount', 'label' => 'Minimum Spend (KSh)', 'type' => 'number', 'step' => '0.01', 'value' => $c->min_amount],
                            ['name' => 'max_uses', 'label' => 'Max Uses', 'type' => 'number', 'value' => $c->max_uses],
                            ['name' => 'expires_at', 'label' => 'Expiry Date', 'type' => 'date', 'value' => $c->expires_at?->toDateString()],
                            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => $c->is_active],
                        ];
                        $expired = $c->expires_at?->isPast();
                        $editConfig = ['title' => 'Edit ' . $c->code, 'action' => route('admin.coupons.update', $c), 'method' => 'PUT', 'fields' => $editFields];
                    @endphp
                    <tr class="hover:bg-surface">
                        <td class="px-5 py-3 font-black tracking-widest">{{ $c->code }}</td>
                        <td class="px-3 py-3 font-bold">{{ $c->type === 'percent' ? $c->value . '% OFF' : money($c->value) . ' OFF' }}</td>
                        <td class="px-3 py-3 text-right">{{ money($c->min_amount) }}</td>
                        <td class="px-3 py-3 text-right">{{ $c->used_count }} {{ $c->max_uses ? '/ ' . $c->max_uses : '/ ∞' }}</td>
                        <td class="px-3 py-3 text-muted">{{ $c->expires_at?->format('d M Y') ?? 'Never' }}</td>
                        <td class="px-3 py-3"><span class="status-badge {{ $c->is_active && ! $expired ? 'status-delivered' : 'status-cancelled' }}">{{ ! $c->is_active ? 'Disabled' : ($expired ? 'Expired' : 'Active') }}</span></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <button type="button" class="font-bold underline mr-3" data-modal-form='@json($editConfig)'>Edit</button>
                            <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" class="inline" data-confirm="Delete code '{{ $c->code }}'?">@csrf @method('DELETE')<button type="submit" class="text-sale font-bold">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
