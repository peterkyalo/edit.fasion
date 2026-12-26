@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit Product' : 'New Product')
@section('heading', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
@php $isEdit = $product->exists; @endphp
<form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-[1fr_360px] gap-5 items-start">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="space-y-5">
        {{-- Basics --}}
        <section class="bg-white border border-hairline p-5">
            <h2 class="text-xs font-black uppercase tracking-widest mb-4 border-b border-hairline pb-3">Product Details</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2"><label class="field-label">Product Name *</label><input type="text" name="name" value="{{ old('name', $product->name) }}" required class="field"></div>
                <div><label class="field-label">Slug</label><input type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="Auto-generated if blank" class="field"></div>
                <div><label class="field-label">SKU</label><input type="text" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Auto-generated if blank" class="field"></div>
                <div class="sm:col-span-2"><label class="field-label">Short Description</label><textarea name="short_description" rows="2" class="field h-auto py-2">{{ old('short_description', $product->short_description) }}</textarea></div>
                <div class="sm:col-span-2"><label class="field-label">Full Description</label><textarea name="description" rows="5" class="field h-auto py-2">{{ old('description', $product->description) }}</textarea></div>
                <div class="sm:col-span-2"><label class="field-label">Fabric &amp; Care</label><textarea name="fabric" rows="2" class="field h-auto py-2">{{ old('fabric', $product->fabric) }}</textarea></div>
            </div>
        </section>

        {{-- Images --}}
        <section class="bg-white border border-hairline p-5">
            <h2 class="text-xs font-black uppercase tracking-widest mb-4 border-b border-hairline pb-3">Product Images</h2>
            @if ($isEdit && $product->images->isNotEmpty())
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2 mb-4">
                    @foreach ($product->images as $img)
                        <div class="border border-hairline relative">
                            <img src="{{ $img->url }}" alt="" class="w-full aspect-[3/4] object-cover">
                            <div class="p-1.5 bg-surface text-[10px] flex items-center justify-between gap-1">
                                <label class="flex items-center gap-1 cursor-pointer font-bold"><input type="radio" name="primary_image" value="{{ $img->id }}" {{ $loop->first ? 'checked' : '' }} class="accent-black"> Main</label>
                                <label class="flex items-center gap-1 cursor-pointer text-sale"><input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="accent-sale"> Del</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <label class="field-label">Upload Images (JPG, PNG, WebP · max 4MB each)</label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="field h-auto py-2 text-xs">
            <div class="mt-3"><label class="field-label">Or add image path / URL</label><input type="text" name="image_url" placeholder="images/catalog/p001.jpg or https://..." class="field"></div>
        </section>

        {{-- Variants / Stock --}}
        <section class="bg-white border border-hairline p-5">
            <div class="flex items-center justify-between border-b border-hairline pb-3 mb-4">
                <h2 class="text-xs font-black uppercase tracking-widest">Sizes &amp; Stock</h2>
                <button type="button" id="add-variant-row" class="text-xs font-black uppercase underline">+ Add Size</button>
            </div>
            <div id="variant-rows" class="space-y-2">
                @php $rows = old('variants', $isEdit && $product->variants->isNotEmpty() ? $product->variants->toArray() : [
                    ['size' => 'XS', 'stock' => 10, 'is_active' => 1], ['size' => 'S', 'stock' => 10, 'is_active' => 1],
                    ['size' => 'M', 'stock' => 10, 'is_active' => 1], ['size' => 'L', 'stock' => 10, 'is_active' => 1],
                    ['size' => 'XL', 'stock' => 10, 'is_active' => 1],
                ]); @endphp
                @foreach ($rows as $i => $v)
                    <div class="variant-row grid grid-cols-[90px_1fr_100px_70px_32px] gap-2 items-center">
                        @if (! empty($v['id']))<input type="hidden" name="variants[{{ $i }}][id]" value="{{ $v['id'] }}">@endif
                        <input type="text" name="variants[{{ $i }}][size]" value="{{ $v['size'] ?? '' }}" placeholder="Size" required class="field h-9 text-xs">
                        <input type="text" name="variants[{{ $i }}][sku]" value="{{ $v['sku'] ?? '' }}" placeholder="Variant SKU (optional)" class="field h-9 text-xs">
                        <input type="number" name="variants[{{ $i }}][stock]" value="{{ $v['stock'] ?? 0 }}" min="0" placeholder="Stock" required class="field h-9 text-xs">
                        <label class="flex items-center gap-1 text-[11px] cursor-pointer"><input type="checkbox" name="variants[{{ $i }}][is_active]" value="1" {{ ! empty($v['is_active']) ? 'checked' : '' }} class="accent-black"> On</label>
                        <button type="button" class="remove-variant text-sale font-bold text-lg leading-none">&times;</button>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Right sidebar --}}
    <div class="space-y-5 lg:sticky lg:top-[88px]">
        <section class="bg-white border border-hairline p-5 space-y-4">
            <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Publish</h2>
            <label class="flex items-center gap-2 text-sm font-bold cursor-pointer"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="accent-bag w-4 h-4"> Active / Published</label>
            <label class="flex items-center gap-2 text-sm font-bold cursor-pointer"><input type="checkbox" name="is_new" value="1" {{ old('is_new', $product->is_new ?? false) ? 'checked' : '' }} class="accent-black w-4 h-4"> Mark as New In</label>
            <label class="flex items-center gap-2 text-sm font-bold cursor-pointer"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }} class="accent-black w-4 h-4"> Feature on Homepage</label>
            <button type="submit" class="btn-bag w-full text-xs">{{ $isEdit ? 'SAVE CHANGES' : 'CREATE PRODUCT' }}</button>
            <a href="{{ route('admin.products.index') }}" class="block text-center text-xs underline text-muted">&larr; Back to products</a>
        </section>

        <section class="bg-white border border-hairline p-5 space-y-4">
            <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Categorisation</h2>
            <div><label class="field-label">Category *</label><select name="category_id" required class="field"><option value="">Select...</option>@foreach ($categories as $c)<option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ ucfirst($c->gender) }} / {{ $c->name }}</option>@endforeach</select></div>
            <div><label class="field-label">Brand *</label><select name="brand_id" required class="field"><option value="">Select...</option>@foreach ($brands as $b)<option value="{{ $b->id }}" {{ old('brand_id', $product->brand_id) == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach</select></div>
            <div><label class="field-label">Gender *</label><select name="gender" required class="field">@foreach (['women', 'men', 'unisex'] as $g)<option value="{{ $g }}" {{ old('gender', $product->gender ?? 'women') === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>@endforeach</select></div>
        </section>

        <section class="bg-white border border-hairline p-5 space-y-4">
            <h2 class="text-xs font-black uppercase tracking-widest border-b border-hairline pb-3">Pricing &amp; Colour</h2>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="field-label">Price (KSh) *</label><input type="number" name="price" step="0.01" min="0" required value="{{ old('price', $product->price) }}" class="field"></div>
                <div><label class="field-label">Compare At (KSh)</label><input type="number" name="compare_at_price" step="0.01" min="0" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="field"></div>
            </div>
            <div><label class="field-label">Cost (KSh)</label><input type="number" name="cost" step="0.01" min="0" value="{{ old('cost', $product->cost) }}" class="field"></div>
            <div><label class="field-label">Colour Name *</label><input type="text" name="colour" required value="{{ old('colour', $product->colour) }}" class="field"></div>
            <div><label class="field-label">Colour Swatch</label><input type="color" name="colour_hex" value="{{ old('colour_hex', $product->colour_hex ?? '#222222') }}" class="h-10 w-full border border-hairline p-1"></div>
            <div><label class="field-label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order) }}" class="field"></div>
        </section>
    </div>
</form>

@if ($isEdit)
    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" data-confirm="Delete this product permanently?" class="mt-5">
        @csrf @method('DELETE')
        <button type="submit" class="w-full bg-white border border-sale text-sale font-black uppercase text-xs py-3 hover:bg-sale hover:text-white transition-colors">Delete Product</button>
    </form>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        const container = document.getElementById('variant-rows');
        const addBtn = document.getElementById('add-variant-row');
        let index = container.querySelectorAll('.variant-row').length;
        addBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'variant-row grid grid-cols-[90px_1fr_100px_70px_32px] gap-2 items-center';
            row.innerHTML = `<input type="text" name="variants[${index}][size]" placeholder="Size" required class="field h-9 text-xs">
                <input type="text" name="variants[${index}][sku]" placeholder="Variant SKU (optional)" class="field h-9 text-xs">
                <input type="number" name="variants[${index}][stock]" value="10" min="0" placeholder="Stock" required class="field h-9 text-xs">
                <label class="flex items-center gap-1 text-[11px] cursor-pointer"><input type="checkbox" name="variants[${index}][is_active]" value="1" checked class="accent-black"> On</label>
                <button type="button" class="remove-variant text-sale font-bold text-lg leading-none">&times;</button>`;
            container.appendChild(row);
            index++;
        });
        container.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-variant')) e.target.closest('.variant-row').remove();
        });
    })();
</script>
@endpush
