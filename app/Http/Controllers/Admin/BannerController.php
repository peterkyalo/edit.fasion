<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    use HandlesImages;

    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBanner($request);
        unset($data['image_path']);
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImages([$request->file('image')], 'uploads/banners')[0];
        } elseif ($request->filled('image_path')) {
            $data['image'] = $request->input('image_path');
        }
        Banner::create($data);
        return back()->with('success', 'Banner created.');
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validateBanner($request, $banner->id);
        unset($data['image_path']);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            $this->deleteImageFile($banner->image);
            $data['image'] = $this->uploadImages([$request->file('image')], 'uploads/banners')[0];
        } elseif ($request->filled('image_path')) {
            $data['image'] = $request->input('image_path');
        }
        $banner->update($data);
        return back()->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->deleteImageFile($banner->image);
        $banner->delete();
        return back()->with('success', 'Banner deleted.');
    }

    private function validateBanner(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'cta_text' => ['required', 'string', 'max:60'],
            'cta_link' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'image_path' => $id ? ['nullable', 'string', 'max:500'] : ['required_without:image', 'nullable', 'string', 'max:500'],
            'position' => ['required', 'in:hero_women,hero_men,editorial_1,editorial_2'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
