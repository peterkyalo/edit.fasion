@extends('admin.layouts.app')

@section('title', 'Banners')
@section('heading', 'Editorial Banners')

@section('content')
@php
    $positions = ['hero_women' => 'Hero — Women', 'hero_men' => 'Hero — Men', 'editorial_1' => 'Editorial 1', 'editorial_2' => 'Editorial 2'];
    $createFields = [
        ['name' => 'title', 'label' => 'Headline', 'type' => 'text', 'required' => true],
        ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'textarea'],
        ['name' => 'cta_text', 'label' => 'Button Text', 'type' => 'text', 'value' => 'SHOP NOW', 'required' => true],
        ['name' => 'cta_link', 'label' => 'Button Link', 'type' => 'text', 'value' => '/shop', 'required' => true],
        ['name' => 'position', 'label' => 'Placement', 'type' => 'select', 'options' => $positions],
        ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'value' => 10],
        ['name' => 'image_path', 'label' => 'Image Path (e.g. images/banners/hero-women.jpg)', 'type' => 'text'],
        ['name' => 'image', 'label' => 'Or Upload Image', 'type' => 'file'],
        ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => true],
    ];
    $createConfig = ['title' => 'Add Banner', 'action' => route('admin.banners.store'), 'method' => 'POST', 'fields' => $createFields];
@endphp
<div class="bg-white border border-hairline">
    <div class="p-4 border-b border-hairline flex items-center justify-between gap-3">
        <p class="text-xs text-muted">Control the hero and editorial banners on the homepage.</p>
        <button type="button" class="btn-bag h-9 text-xs px-4" data-modal-form='@json($createConfig)'>+ Add Banner</button>
    </div>
    <div class="divide-y divide-hairline">
        @foreach ($banners as $b)
            @php
                $editFields = [
                    ['name' => 'title', 'label' => 'Headline', 'type' => 'text', 'value' => $b->title, 'required' => true],
                    ['name' => 'subtitle', 'label' => 'Subtitle', 'type' => 'textarea', 'value' => $b->subtitle],
                    ['name' => 'cta_text', 'label' => 'Button Text', 'type' => 'text', 'value' => $b->cta_text, 'required' => true],
                    ['name' => 'cta_link', 'label' => 'Button Link', 'type' => 'text', 'value' => $b->cta_link, 'required' => true],
                    ['name' => 'position', 'label' => 'Placement', 'type' => 'select', 'value' => $b->position, 'options' => $positions],
                    ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'value' => $b->sort_order],
                    ['name' => 'image_path', 'label' => 'Image Path', 'type' => 'text', 'value' => $b->image],
                    ['name' => 'image', 'label' => 'Or Upload New Image', 'type' => 'file'],
                    ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'value' => 1, 'checked' => $b->is_active],
                ];
                $editConfig = ['title' => 'Edit Banner', 'action' => route('admin.banners.update', $b), 'method' => 'PUT', 'fields' => $editFields];
            @endphp
            <div class="p-4 flex flex-col sm:flex-row gap-4 items-start">
                <img src="{{ image_url($b->image) }}" alt="" class="w-full sm:w-52 aspect-[16/9] object-cover bg-surface shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-black uppercase tracking-widest bg-ink text-white px-2 py-0.5">{{ $positions[$b->position] ?? $b->position }}</span>
                        <span class="status-badge {{ $b->is_active ? 'status-delivered' : 'status-cancelled' }}">{{ $b->is_active ? 'Active' : 'Hidden' }}</span>
                    </div>
                    <h3 class="text-lg font-black uppercase tracking-wide mt-2">{{ $b->title }}</h3>
                    <p class="text-xs text-muted mt-1">{{ $b->subtitle }}</p>
                    <p class="text-xs mt-2 font-bold">CTA: {{ $b->cta_text }} <span class="text-muted font-normal">(&rarr; {{ $b->cta_link }})</span></p>
                    <div class="flex items-center gap-3 mt-3 text-xs">
                        <button type="button" class="font-bold underline" data-modal-form='@json($editConfig)'>Edit</button>
                        <form action="{{ route('admin.banners.destroy', $b) }}" method="POST" data-confirm="Delete this banner?">@csrf @method('DELETE')<button type="submit" class="text-sale font-bold">Delete</button></form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
