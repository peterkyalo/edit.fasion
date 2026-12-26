<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }} · EDIT.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;600;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Jost', Arial, sans-serif; margin: 40px; color: #2d2d2d; font-size: 13px; }
        h1 { font-size: 32px; font-weight: 900; letter-spacing: -1px; margin: 0; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th { background: #2d2d2d; color: #fff; text-align: left; padding: 10px; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        .right { text-align: right; }
        .muted { color: #666; }
        .totals { width: 280px; margin-left: auto; margin-top: 20px; }
        .totals div { display: flex; justify-content: space-between; padding: 5px 0; }
        .grand { font-size: 17px; font-weight: 900; border-top: 2px solid #2d2d2d; margin-top: 8px; padding-top: 10px; }
        @media print { body { margin: 20px; } }
    </style>
</head>
<body onload="window.print()">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:3px solid #2d2d2d;padding-bottom:20px">
        <div><h1>EDIT<span style="color:#018849">.</span></h1><p class="muted">EDIT. Fashion Ltd · hello@editfashion.com</p></div>
        <div class="right"><strong style="font-size:20px;text-transform:uppercase">Invoice</strong><p class="muted">{{ $order->order_number }}<br>{{ $order->placed_at->format('d M Y') }}</p></div>
    </div>
    <div style="display:flex;justify-content:space-between;margin-top:24px">
        <div><p class="muted" style="text-transform:uppercase;font-size:10px;font-weight:800;letter-spacing:1px">Bill To</p><strong>{{ $order->full_name }}</strong><br>{{ $order->email }}<br>{{ $order->phone }}</div>
        <div class="right"><p class="muted" style="text-transform:uppercase;font-size:10px;font-weight:800;letter-spacing:1px">Ship To</p>{{ $order->shipping_address['line1'] ?? '' }}<br>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['postcode'] ?? '' }}<br>{{ $order->shipping_address['country'] ?? '' }}</div>
    </div>
    <table>
        <thead><tr><th>Item</th><th>Size</th><th class="right">Qty</th><th class="right">Unit</th><th class="right">Total</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr><td><strong>{{ $item->brand_name }}</strong><br>{{ $item->product_name }}</td><td>{{ $item->size }}</td><td class="right">{{ $item->quantity }}</td><td class="right">{{ money($item->price) }}</td><td class="right"><strong>{{ money($item->line_total) }}</strong></td></tr>
            @endforeach
        </tbody>
    </table>
    <div class="totals">
        <div><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
        @if ($order->discount > 0)<div><span>Discount ({{ $order->coupon_code }})</span><span>-{{ money($order->discount) }}</span></div>@endif
        <div><span>Delivery</span><span>{{ $order->shipping == 0 ? 'FREE' : money($order->shipping) }}</span></div>
        <div class="grand"><span>Total</span><span>{{ money($order->total) }}</span></div>
    </div>
    <p class="muted" style="margin-top:50px;font-size:11px">Thank you for shopping with EDIT. · Status: {{ ucfirst($order->status) }} @if ($order->tracking_number) · Tracking: {{ $order->tracking_number }} @endif</p>
</body>
</html>
