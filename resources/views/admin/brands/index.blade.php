@extends('admin.layouts.app')

@section('title', 'Brands')
@section('heading', 'Brands')

@section('content')
<div class="bg-white border border-hairline">
    <div class="p-4 border-b border-hairline flex items-center justify-between gap-3">
        <p class="text-xs text-muted">Manage your own labels and partner brands.</p>
        @php
            $createFields = [
                ['name' => 'name', 'label' => 'Brand Name', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug (optional)', 'type' => 'text'],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'logo', 'label' => 'Logo URL (optional)', 'type' => 'text'],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => true],
            ];
            $createConfig = ['title' => 'Add Brand', 'action' => route('admin.brands.store'), 'method' => 'POST', 'fields' => $createFields];
        @endphp
        <button type="button" class="btn-bag h-9 text-xs px-4" data-modal-form='@json($createConfig)'>+ Add Brand</button>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 p-4">
        @foreach ($brands as $b)
            @php
                $editFields = [
                    ['name' => 'name', 'label' => 'Brand Name', 'type' => 'text', 'value' => $b->name, 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'value' => $b->slug],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'value' => $b->description],
                    ['name' => 'logo', 'label' => 'Logo URL', 'type' => 'text', 'value' => $b->logo],
                    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => $b->is_active],
                ];
                $editConfig = ['title' => 'Edit ' . $b->name, 'action' => route('admin.brands.update', $b), 'method' => 'PUT', 'fields' => $editFields];
            @endphp
            <div class="border border-hairline p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-lg font-black uppercase tracking-widest">{{ $b->name }}</h3>
                        <span class="status-badge {{ $b->is_active ? 'status-delivered' : 'status-cancelled' }}">{{ $b->is_active ? 'Active' : 'Hidden' }}</span>
                    </div>
                    <p class="text-xs text-muted mt-1.5 line-clamp-2">{{ $b->description }}</p>
                    <p class="text-xs font-bold mt-3">{{ $b->products_count }} products · <span class="text-muted font-normal">{{ $b->slug }}</span></p>
                </div>
                <div class="flex items-center gap-3 mt-4 pt-3 border-t border-hairline text-xs">
                    <button type="button" class="font-bold underline" data-modal-form='@json($editConfig)'>Edit</button>
                    <form action="{{ route('admin.brands.destroy', $b) }}" method="POST" data-confirm="Delete brand '{{ $b->name }}'?">@csrf @method('DELETE')<button type="submit" class="text-sale font-bold">Delete</button></form>
                    <a href="{{ route('brand', $b->slug) }}" target="_blank" class="text-muted ml-auto hover:text-black">View &#8599;</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
