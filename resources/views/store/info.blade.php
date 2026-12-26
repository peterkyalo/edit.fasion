@extends('store.layouts.app')

@section('title', 'Help & Info | EDIT. Fashion')
@section('description', 'Delivery, returns, size guide, contact details and FAQs for EDIT. Fashion.')

@section('content')
<div class="max-w-[1000px] mx-auto px-4 sm:px-5 pt-8">
    <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">Help &amp; Info</h1>
    <p class="text-sm text-muted mt-1">Everything you need to know about shopping with EDIT.</p>

    <nav class="flex flex-wrap gap-2 mt-6 text-xs font-bold uppercase tracking-wide">
        <a href="#delivery" class="border border-ink px-3 py-2 hover:bg-ink hover:text-white">Delivery</a>
        <a href="#returns" class="border border-hairline px-3 py-2 hover:border-black">Returns</a>
        <a href="#size-guide" class="border border-hairline px-3 py-2 hover:border-black">Size Guide</a>
        <a href="#contact" class="border border-hairline px-3 py-2 hover:border-black">Contact</a>
        <a href="#faqs" class="border border-hairline px-3 py-2 hover:border-black">FAQs</a>
    </nav>

    <div class="mt-8 space-y-10">
        <section id="delivery" class="border-t-2 border-ink pt-5 scroll-mt-36">
            <h2 class="text-xl font-black uppercase tracking-wide">Delivery</h2>
            <div class="mt-3 text-sm text-muted space-y-2">
                <p><strong class="text-black">Standard Delivery:</strong> {{ money(setting('standard_shipping', 3.99)) }} or FREE on orders over {{ money(setting('free_shipping_threshold', 40)) }}. Arrives in 3–5 working days.</p>
                <p><strong class="text-black">Express Delivery:</strong> {{ money(setting('express_shipping', 6.99)) }}. Arrives in 1–2 working days with tracking.</p>
                <p>Order tracking numbers are added to your order page once your parcel is dispatched.</p>
            </div>
        </section>

        <section id="returns" class="border-t-2 border-ink pt-5 scroll-mt-36">
            <h2 class="text-xl font-black uppercase tracking-wide">Returns</h2>
            <p class="mt-3 text-sm text-muted">Return unworn items with tags attached within <strong class="text-black">28 days of delivery</strong> using our prepaid returns label. Refunds are issued to your original payment method within 5 working days of receipt.</p>
        </section>

        <section id="size-guide" class="border-t-2 border-ink pt-5 scroll-mt-36">
            <h2 class="text-xl font-black uppercase tracking-wide">Size Guide</h2>
            <p class="mt-3 text-sm text-muted">Measurements are in cm. If you are between sizes, we recommend sizing up for a relaxed fit. Footwear sizes shown on shoe products are EU sizes.</p>
            <div class="overflow-x-auto mt-4">
                <table class="w-full text-xs border-collapse">
                    <thead><tr class="bg-ink text-white uppercase"><th class="p-2.5 text-left">Size</th><th class="p-2.5">UK</th><th class="p-2.5">EU</th><th class="p-2.5">Bust / Chest</th><th class="p-2.5">Waist</th><th class="p-2.5">Hips</th></tr></thead>
                    <tbody class="divide-y divide-hairline text-center">
                        <tr><td class="p-2.5 font-bold text-left">XS</td><td>6</td><td>34</td><td>80</td><td>62</td><td>88</td></tr>
                        <tr><td class="p-2.5 font-bold text-left">S</td><td>8</td><td>36</td><td>84</td><td>66</td><td>92</td></tr>
                        <tr><td class="p-2.5 font-bold text-left">M</td><td>10</td><td>38</td><td>88</td><td>70</td><td>96</td></tr>
                        <tr><td class="p-2.5 font-bold text-left">L</td><td>12</td><td>40</td><td>93</td><td>75</td><td>101</td></tr>
                        <tr><td class="p-2.5 font-bold text-left">XL</td><td>14</td><td>42</td><td>98</td><td>80</td><td>106</td></tr>
                        <tr><td class="p-2.5 font-bold text-left">XXL</td><td>16</td><td>44</td><td>103</td><td>85</td><td>111</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="contact" class="border-t-2 border-ink pt-5 scroll-mt-36">
            <h2 class="text-xl font-black uppercase tracking-wide">Contact Us</h2>
            <p class="mt-3 text-sm text-muted">Our customer care team is here Monday to Friday, 9am–6pm (GMT).</p>
            <p class="mt-2 text-sm"><strong>Email:</strong> <a href="mailto:{{ setting('contact_email', 'hello@editfashion.com') }}" class="underline">{{ setting('contact_email', 'hello@editfashion.com') }}</a> &nbsp;·&nbsp; <strong>Phone:</strong> {{ setting('contact_phone', '+44 (0)20 7946 0821') }}</p>
        </section>

        <section id="faqs" class="border-t-2 border-ink pt-5 scroll-mt-36">
            <h2 class="text-xl font-black uppercase tracking-wide">FAQs</h2>
            <div class="mt-4 border-t border-hairline">
                <details class="border-b border-hairline">
                    <summary class="py-3.5 text-sm font-bold uppercase cursor-pointer">How do I track my order?</summary>
                    <p class="pb-4 text-sm text-muted">Sign in and open <a href="{{ route('account.orders') }}" class="underline font-bold">Order History</a> to see status updates and your tracking number once dispatched.</p>
                </details>
                <details class="border-b border-hairline">
                    <summary class="py-3.5 text-sm font-bold uppercase cursor-pointer">Can I use more than one promo code?</summary>
                    <p class="pb-4 text-sm text-muted">Only one promo code can be applied per order. Enter it in your bag before checking out.</p>
                </details>
                <details class="border-b border-hairline">
                    <summary class="py-3.5 text-sm font-bold uppercase cursor-pointer">Do I need an account to shop?</summary>
                    <p class="pb-4 text-sm text-muted">No — you can check out as a guest. Creating an account saves your addresses, wishlist and order history, and merges your guest bag automatically when you sign in.</p>
                </details>
            </div>
        </section>
    </div>
</div>
@endsection
