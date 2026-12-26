@extends('admin.layouts.app')

@section('title', 'Categories')
@section('heading', 'Categories')

@section('content')
<div class="bg-white border border-hairline">
    <div class="p-4 border-b border-hairline flex items-center justify-between gap-3">
        <p class="text-xs text-muted">Organise products by gender and collection.</p>
        @php
            $createFields = [
                ['name' => 'name', 'label' => 'Category Name', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug (optional)', 'type' => 'text'],
                ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'options' => ['women' => 'Women', 'men' => 'Men', 'unisex' => 'Unisex']],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'value' => 10],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'image_path', 'label' => 'Image Path (e.g. images/catalog/p011.jpg)', 'type' => 'text'],
                ['name' => 'image', 'label' => 'Or Upload Image', 'type' => 'file'],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => true],
            ];
            $createConfig = ['title' => 'Add Category', 'action' => route('admin.categories.store'), 'method' => 'POST', 'fields' => $createFields];
        @endphp
        <button type="button" class="btn-bag h-9 text-xs px-4" data-modal-form='@json($createConfig)'>+ Add Category</button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-surface text-[10px] font-black uppercase tracking-widest text-muted"><tr>
                <th class="text-left px-5 py-3">Category</th><th class="text-left px-3 py-3">Gender</th>
                <th class="text-right px-3 py-3">Products</th><th class="text-right px-3 py-3">Order</th>
                <th class="text-left px-3 py-3">Status</th><th class="text-right px-5 py-3">Actions</th>
            </tr></thead>
            <tbody class="divide-y divide-hairline">
                @foreach ($categories as $c)
                    @php
                        $editFields = [
                            ['name' => 'name', 'label' => 'Category Name', 'type' => 'text', 'value' => $c->name, 'required' => true],
                            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'value' => $c->slug],
                            ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'value' => $c->gender, 'options' => ['women' => 'Women', 'men' => 'Men', 'unisex' => 'Unisex']],
                            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'value' => $c->sort_order],
                            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'value' => $c->description],
                            ['name' => 'image_path', 'label' => 'Image Path', 'type' => 'text', 'value' => $c->image],
                            ['name' => 'image', 'label' => 'Or Upload New Image', 'type' => 'file'],
                            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => $c->is_active],
                        ];
                        $editConfig = ['title' => 'Edit ' . $c->name, 'action' => route('admin.categories.update', $c), 'method' => 'PUT', 'fields' => $editFields];
                    @endphp
                    <tr class="hover:bg-surface">
                        <td class="px-5 py-2.5">
                            <div class="flex items-center gap-3">
                                @if ($c->image)<img src="{{ image_url($c->image) }}" alt="" class="w-10 h-12 object-cover bg-surface shrink-0">@else<span class="w-10 h-12 bg-surface shrink-0"></span>@endif
                                <div><p class="font-bold">{{ $c->name }}</p><p class="text-muted">{{ $c->slug }}</p></div>
                            </div>
                        </td>
                        <td class="px-3 py-2.5 uppercase">{{ $c->gender }}</td>
                        <td class="px-3 py-2.5 text-right font-bold">{{ $c->products_count }}</td>
                        <td class="px-3 py-2.5 text-right text-muted">{{ $c->sort_order }}</td>
                        <td class="px-3 py-2.5"><span class="status-badge {{ $c->is_active ? 'status-delivered' : 'status-cancelled' }}">{{ $c->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td class="px-5 py-2.5 text-right whitespace-nowrap">
                            <button type="button" class="font-bold underline mr-3" data-modal-form='@json($editConfig)'>Edit</button>
                            <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="inline" data-confirm="Delete category '{{ $c->name }}'?">@csrf @method('DELETE')<button type="submit" class="text-sale font-bold">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
