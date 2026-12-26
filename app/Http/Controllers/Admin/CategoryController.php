<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    use HandlesImages;

    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('gender')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:categories,slug'],
            'gender' => ['required', 'in:women,men,unisex'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:500'],
        ]);
        unset($data['image_path']);
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImages([$request->file('image')], 'uploads/categories')[0];
        } elseif ($request->filled('image_path')) {
            $data['image'] = $request->input('image_path');
        }
        Category::create($data);
        return back()->with('success', 'Category created.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:categories,slug,' . $category->id],
            'gender' => ['required', 'in:women,men,unisex'],
            'parent_id' => ['nullable', 'exists:categories,id', Rule::notIn([$category->id])],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:500'],
        ]);
        unset($data['image_path']);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            $this->deleteImageFile($category->image);
            $data['image'] = $this->uploadImages([$request->file('image')], 'uploads/categories')[0];
        } elseif ($request->filled('image_path')) {
            $data['image'] = $request->input('image_path');
        }
        $category->update($data);
        return back()->with('success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Cannot delete a category with products assigned to it.');
        }
        $this->deleteImageFile($category->image);
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
