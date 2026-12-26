@extends('store.layouts.app')

@section('title', $heading . ' | EDIT. Fashion')
@section('description', $subheading)

@section('content')
@include('store.partials.breadcrumbs', ['breadcrumbs' => $breadcrumbs])

<div class="max-w-[1600px] mx-auto px-4 sm:px-5 pt-4">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-hairline pb-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight">{{ $heading }}</h1>
            <p class="text-sm text-muted mt-1">{{ $subheading }}</p>
        </div>
        <p class="text-[12px] font-bold uppercase tracking-wide text-muted">{{ $products->total() }} {{ $products->total() === 1 ? 'item' : 'items' }}</p>
    </div>

    <div class="grid lg:grid-cols-[220px_1fr] gap-6 pt-5">
        {{-- Filter sidebar --}}
        <aside class="lg:block">
            <div class="flex items-center justify-between lg:hidden mb-3">
                <button type="button" id="mobile-filter-btn" class="btn-outline text-xs h-9 w-full">FILTER &amp; SORT</button>
            </div>
            <div id="filter-panel" class="hidden lg:block">
                <form id="filter-form" method="GET" action="{{ request()->url() }}" class="space-y-5">
                    @if ($mode === 'search' || request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                    @if (request('is_new') && ! request()->has('new'))<input type="hidden" name="new" value="1">@endif

                    <div class="flex items-center justify-between border-b border-hairline pb-2">
                        <span class="text-xs font-black uppercase tracking-widest">Filter</span>
                        <a href="{{ $baseUrl }}" class="text-[11px] text-muted underline hover:text-black">Clear all</a>
                    </div>

                    {{-- Sort --}}
                    <div>
                        <label class="field-label" for="sort-select">Sort by</label>
                        <select name="sort" id="sort-select" class="field text-[13px]">
                            <option value="featured" {{ $sort === 'featured' ? 'selected' : '' }}>Featured</option>
                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="discount" {{ $sort === 'discount' ? 'selected' : '' }}>Biggest Discount</option>
                        </select>
                    </div>

                    {{-- Category --}}
                    <div>
                        <p class="field-label">Category</p>
                        <ul class="space-y-1.5 text-[13px]">
                            @foreach ($facets['categories'] as $c)
                                <li><a href="{{ route('category', $c->slug) }}" class="hover:underline {{ ($category?->id === $c->id) ? 'font-black text-black' : 'text-muted' }}">{{ $c->name }}</a></li>
                            @endforeach
                            @if ($gender)
                                <li><a href="{{ route($gender) }}" class="hover:underline text-muted">All {{ ucfirst($gender) }}</a></li>
                            @endif
                        </ul>
                    </div>

                    {{-- Size --}}
                    <div>
                        <p class="field-label">Size</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($facets['sizes'] as $size)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="size[]" value="{{ $size }}"
                                           class="sr-only peer"
                                           {{ in_array($size, (array) (is_array(request('size')) ? request('size') : array_filter(explode(',', (string) request('size'))))) ? 'checked' : '' }}>
                                    <span class="inline-flex items-center justify-center min-w-[36px] h-8 px-2 text-xs font-bold border border-hairline peer-checked:bg-black peer-checked:text-white peer-checked:border-black hover:border-black">{{ $size }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Colour --}}
                    <div>
                        <p class="field-label">Colour</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($facets['colours'] as $colour)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="colour[]" value="{{ $colour }}" class="sr-only peer" {{ in_array($colour, (array) request('colour')) ? 'checked' : '' }}>
                                    <span class="inline-block px-2.5 py-1 text-xs border border-hairline peer-checked:bg-black peer-checked:text-white peer-checked:border-black hover:border-black">{{ $colour }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Brand --}}
                    <div>
                        <p class="field-label">Brand</p>
                        <div class="space-y-1.5 max-h-44 overflow-y-auto admin-scroll text-[13px]">
                            @foreach ($facets['brands'] as $b)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="brand[]" value="{{ $b->slug }}" class="accent-black"
                                           {{ in_array($b->slug, (array) request('brand')) ? 'checked' : '' }}>
                                    <span>{{ $b->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Price --}}
                    <div>
                        <p class="field-label">Price</p>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min KSh" min="0" step="1" class="field h-9 text-xs">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max KSh" min="0" step="1" class="field h-9 text-xs">
                        </div>
                    </div>

                    {{-- Flags --}}
                    <div class="space-y-2 text-[13px]">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="sale" value="1" class="accent-sale" {{ request('sale') ? 'checked' : '' }}> Sale only</label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="new" value="1" class="accent-black" {{ (request('new') || request('is_new')) ? 'checked' : '' }}> New in only</label>
                    </div>

                    <button type="submit" class="btn-dark w-full h-10 text-xs">Apply Filters</button>
                </form>
            </div>
        </aside>

        {{-- Product grid --}}
        <div>
            {{-- Active filter chips --}}
            @if ($activeFilters)
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="text-[11px] font-black uppercase tracking-wide text-muted">Active:</span>
                    @foreach ($activeFilters as $key => $value)
                        <span class="bg-surface border border-hairline px-2.5 py-1 text-[11px] font-semibold uppercase">
                            @if ($key === 'sale') Sale
                            @elseif ($key === 'new') New In
                            @elseif ($key === 'min_price') Min {{ money($value) }}
                            @elseif ($key === 'max_price') Max {{ money($value) }}
                            @else {{ str_replace('_', ' ', $key) }}: {{ is_array($value) ? implode(', ', $value) : $value }}
                            @endif
                        </span>
                    @endforeach
                    <a href="{{ $baseUrl }}" class="text-[11px] underline text-sale font-bold">Clear</a>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="bg-surface p-12 text-center">
                    <h2 class="text-xl font-black uppercase tracking-wide">No items found</h2>
                    <p class="text-sm text-muted mt-2">Try adjusting your filters or searching for something else.</p>
                    <a href="{{ route('shop') }}" class="btn-dark mt-5 text-xs">Shop All</a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-x-2 sm:gap-x-3 gap-y-7">
                    @foreach ($products as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-10">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
