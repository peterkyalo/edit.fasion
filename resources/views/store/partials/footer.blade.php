<footer class="bg-ink text-white mt-16">
    <div class="max-w-[1600px] mx-auto px-5 py-12 grid grid-cols-2 md:grid-cols-5 gap-8 text-sm">
        <div class="col-span-2 md:col-span-1">
            <a href="/" class="text-[34px] font-black uppercase tracking-tighter leading-none">{{ rtrim((string) setting('store_name', 'EDIT'), '.') }}<span class="text-lime">.</span></a>
            <p class="text-[#b5b5b5] mt-4 text-[13px] leading-relaxed">Created by us, styled by you. Trend-led fashion, everyday essentials and labels worth discovering.</p>
            <div class="flex gap-2 mt-5">
                <span class="w-8 h-8 border border-white/30 flex items-center justify-center text-xs font-bold">IG</span>
                <span class="w-8 h-8 border border-white/30 flex items-center justify-center text-xs font-bold">TT</span>
                <span class="w-8 h-8 border border-white/30 flex items-center justify-center text-xs font-bold">PI</span>
            </div>
        </div>
        <div>
            <p class="text-xs font-black uppercase tracking-widest mb-4 text-white">Shop</p>
            <ul class="space-y-2.5 text-[#c8c8c8]">
                <li><a href="{{ route('women') }}" class="hover:text-white">Women</a></li>
                <li><a href="{{ route('men') }}" class="hover:text-white">Men</a></li>
                <li><a href="{{ route('new-in') }}" class="hover:text-white">New In</a></li>
                <li><a href="{{ route('sale') }}" class="hover:text-white">Sale</a></li>
                <li><a href="{{ route('brands') }}" class="hover:text-white">Brands</a></li>
            </ul>
        </div>
        <div>
            <p class="text-xs font-black uppercase tracking-widest mb-4 text-white">Help &amp; Info</p>
            <ul class="space-y-2.5 text-[#c8c8c8]">
                <li><a href="{{ route('info') }}#faqs" class="hover:text-white">Track Your Order</a></li>
                <li><a href="{{ route('info') }}#delivery" class="hover:text-white">Delivery &amp; Returns</a></li>
                <li><a href="{{ route('info') }}#size-guide" class="hover:text-white">Size Guide</a></li>
                <li><a href="{{ route('info') }}#contact" class="hover:text-white">Contact Us</a></li>
                <li><a href="{{ route('info') }}#faqs" class="hover:text-white">FAQs</a></li>
            </ul>
        </div>
        <div>
            <p class="text-xs font-black uppercase tracking-widest mb-4 text-white">My Account</p>
            <ul class="space-y-2.5 text-[#c8c8c8]">
                <li><a href="{{ route('account.index') }}" class="hover:text-white">My Details</a></li>
                <li><a href="{{ route('account.orders') }}" class="hover:text-white">Order History</a></li>
                <li><a href="{{ route('wishlist.index') }}" class="hover:text-white">Saved Items</a></li>
                <li><a href="{{ route('bag.index') }}" class="hover:text-white">Shopping Bag</a></li>
                @if (auth()->check() && auth()->user()->is_admin)
                    <li><a href="{{ route('admin.dashboard') }}" class="text-lime font-bold hover:underline">Admin Dashboard</a></li>
                @endif
            </ul>
        </div>
        <div class="col-span-2 md:col-span-1">
            <p class="text-xs font-black uppercase tracking-widest mb-4 text-white">Get 20% Off</p>
            <p class="text-[#c8c8c8] text-[13px] mb-3">Sign up for new drops, styling edits and exclusive offers.</p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex">
                @csrf
                <input type="email" name="email" required placeholder="Email address" class="bg-white text-black px-3 h-10 text-xs w-full min-w-0 outline-none">
                <button type="submit" class="bg-lime text-black font-black px-3 h-10 text-xs uppercase shrink-0">Join</button>
            </form>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="max-w-[1600px] mx-auto px-5 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[12px] text-[#9b9b9b]">
            <p>&copy; {{ date('Y') }} EDIT. Fashion Ltd. All rights reserved.</p>
            <div class="flex flex-wrap gap-4">
                <span>Visa</span><span>Mastercard</span><span>Amex</span><span>PayPal</span><span>Apple Pay</span>
                <span class="ml-2 text-[#c8c8c8]">{{ setting('contact_email', 'hello@editfashion.com') }}</span>
            </div>
        </div>
    </div>
</footer>

@php
    $womenNav = $navCategories->whereIn('gender', ['women', 'unisex'])->map(fn ($c) => ['name' => $c->name, 'url' => route('category', $c->slug)])->values();
    $menNav = $navCategories->whereIn('gender', ['men', 'unisex'])->map(fn ($c) => ['name' => $c->name, 'url' => route('category', $c->slug)])->values();
    $brandNav = $navBrands->take(10)->map(fn ($b) => ['name' => $b->name, 'url' => route('brand', $b->slug)])->values();
@endphp
<script>
    window.EDIT_NAV = {
        women: @json($womenNav),
        men: @json($menNav),
        brands: @json($brandNav),
    };
</script>
