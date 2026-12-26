@extends('admin.layouts.app')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
    <div class="bg-white border border-hairline p-4"><p class="text-[10px] font-black uppercase tracking-widest text-muted">Total Products</p><p class="text-2xl font-black mt-1">{{ $summary['total'] }}</p></div>
    <div class="bg-white border border-hairline p-4"><p class="text-[10px] font-black uppercase tracking-widest text-muted">Active</p><p class="text-2xl font-black mt-1 text-bag">{{ $summary['active'] }}</p></div>
    <div class="bg-white border border-hairline p-4"><p class="text-[10px] font-black uppercase tracking-widest text-muted">On Sale</p><p class="text-2xl font-black mt-1 text-sale">{{ $summary['sale'] }}</p></div>
    <div class="bg-white border border-hairline p-4"><p class="text-[10px] font-black uppercase tracking-widest text-muted">Low Stock Sizes</p><p class="text-2xl font-black mt-1 text-[#b57b00]">{{ $summary['low_stock'] }}</p></div>
</div>

<div class="bg-white border border-hairline">
    <div class="p-4 border-b border-hairline flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, SKU or brand..." class="field h-9 text-xs max-w-xs">
            <select name="category" class="field h-9 text-xs w-auto">
                <option value="">All Categories</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
            </select>
            <select name="gender" class="field h-9 text-xs w-auto">
                <option value="">All Genders</option>
                @foreach (['women', 'men', 'unisex'] as $g)<option value="{{ $g }}" {{ request('gender') === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>@endforeach
            </select>
            <select name="status" class="field h-9 text-xs w-auto">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button type="submit" class="btn-dark h-9 text-xs px-4">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="px-2 h-9 flex items-center text-xs underline text-muted">Reset</a>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn-bag h-9 text-xs px-4">+ Add Product</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface text-[10px] font-black uppercase tracking-widest text-muted"><tr>
                <th class="text-left px-4 py-3">Product</th>
                <th class="text-left px-3 py-3">Category / Brand</th>
                <th class="text-left px-3 py-3">Gender</th>
                <th class="text-right px-3 py-3">Price</th>
                <th class="text-right px-3 py-3">Stock</th>
                <th class="text-left px-3 py-3">Status</th>
                <th class="text-right px-4 py-3">Actions</th>
            </tr></thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($products as $p)
                    <tr class="hover:bg-surface">
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-10 h-12 object-cover bg-surface shrink-0">
                                <div class="min-w-0"><p class="font-bold truncate max-w-[260px]">{{ $p->name }}</p><p class="text-muted">{{ $p->sku }} @if ($p->is_on_sale)<span class="text-sale font-black ml-1">-{{ $p->discount_percent }}%</span>@endif</p></div>
                            </div>
                        </td>
                        <td class="px-3 py-2.5"><p>{{ $p->category?->name }}</p><p class="text-muted">{{ $p->brand?->name }}</p></td>
                        <td class="px-3 py-2.5 uppercase">{{ $p->gender }}</td>
                        <td class="px-3 py-2.5 text-right"><p class="font-black {{ $p->is_on_sale ? 'text-sale' : '' }}">{{ money($p->price) }}</p>@if ($p->is_on_sale)<p class="text-muted line-through">{{ money($p->compare_at_price) }}</p>@endif</td>
                        <td class="px-3 py-2.5 text-right font-bold {{ $p->total_stock <= 5 ? 'text-[#b57b00]' : '' }}">{{ $p->total_stock }}</td>
                        <td class="px-3 py-2.5 align-middle">
                            <span class="status-badge {{ $p->is_active ? 'status-delivered' : 'status-cancelled' }}">{{ $p->is_active ? 'Active' : 'Draft' }}</span>
                            @if ($p->is_featured) <span class="status-badge status-processing ml-1">Featured</span>@endif
                        </td>
                        <td class="px-4 py-2.5 text-right whitespace-nowrap align-middle">
                            <div class="admin-product-actions inline-flex items-center justify-end gap-2">
                            <a href="{{ route('admin.products.edit', $p) }}" class="font-bold underline mr-3">Edit</a>
                            <form action="{{ route('admin.products.toggle', $p) }}" method="POST" class="inline">@csrf<button type="submit" class="text-muted hover:text-black mr-3">{{ $p->is_active ? 'Unpublish' : 'Publish' }}</button></form>
                            <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline" data-confirm="Delete '{{ $p->name }}'? This cannot be undone.">@csrf @method('DELETE')<button type="submit" class="text-sale font-bold hover:underline">Delete</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-10 text-center text-muted">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($products->hasPages())<div class="p-4 border-t border-hairline">{{ $products->links() }}</div>@endif
</div>
@endsection
