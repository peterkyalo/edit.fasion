<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use HandlesImages;

    public function index(Request $request): View
    {
        $query = Product::with(['images', 'brand', 'category', 'variants']);

        if ($search = $request->get('q')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$search}%")));
        }
        if ($category = $request->get('category')) {
            $query->where('category_id', $category);
        }
        if ($gender = $request->get('gender')) {
            $query->where('gender', $gender);
        }
        if ($status = $request->get('status')) {
            $query->where('is_active', $status === 'active');
        }
        if ($request->boolean('sale')) {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
        }

        $products = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $summary = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'sale' => Product::whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price')->count(),
            'low_stock' => ProductVariant::where('stock', '<=', 5)->count(),
        ];

        return view('admin.products.index', compact('products', 'categories', 'brands', 'summary'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'gender' => 'women', 'colour_hex' => '#222222']),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        unset($data['image_url'], $data['images']);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $data['sku'] = ($data['sku'] ?? null) ?: 'ED-' . strtoupper(Str::random(6));
        $data['is_active'] = $request->boolean('is_active');
        $data['is_new'] = $request->boolean('is_new');
        $data['is_featured'] = $request->boolean('is_featured');

        $product = DB::transaction(function () use ($data, $request) {
            $product = Product::create($data);
            $paths = $this->uploadImages($request->file('images', []));
            if ($request->filled('image_url') && ! $paths) {
                $paths[] = $request->input('image_url');
            }
            foreach ($paths as $i => $path) {
                ProductImage::create(['product_id' => $product->id, 'path' => $path, 'sort_order' => $i]);
            }
            $this->syncVariants($product, $request);
            return $product;
        });

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants', 'category', 'brand']);
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);
        unset($data['image_url'], $data['images']);
        if (empty($data['slug'])) {
            unset($data['slug']);
        }
        $data['sku'] = ($data['sku'] ?? null) ?: ($product->sku ?: 'ED-' . strtoupper(Str::random(6)));
        $data['is_active'] = $request->boolean('is_active');
        $data['is_new'] = $request->boolean('is_new');
        $data['is_featured'] = $request->boolean('is_featured');

        DB::transaction(function () use ($data, $request, $product) {
            $product->update($data);

            $remove = array_map('intval', (array) $request->input('remove_images', []));
            foreach ($product->images()->whereIn('id', $remove)->get() as $image) {
                $this->deleteImageFile($image->path);
                $image->delete();
            }

            $paths = $this->uploadImages($request->file('images', []));
            $nextOrder = (int) $product->images()->max('sort_order') + 1;
            foreach ($paths as $path) {
                ProductImage::create(['product_id' => $product->id, 'path' => $path, 'sort_order' => $nextOrder++]);
            }

            if ($request->filled('image_url')) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $request->input('image_url'),
                    'sort_order' => $nextOrder++,
                ]);
            }

            if ($primary = $request->input('primary_image')) {
                $product->images()->where('id', (int) $primary)->update(['sort_order' => -1]);
                $order = 0;
                foreach ($product->images()->where('id', '!=', (int) $primary)->orderBy('sort_order')->get() as $img) {
                    $img->update(['sort_order' => $order++]);
                }
            }

            $this->syncVariants($product, $request);
        });

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ($product->images as $image) {
            $this->deleteImageFile($image->path);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);
        return back()->with('success', $product->is_active ? 'Product published.' : 'Product moved to draft.');
    }

    private function validateProduct(Request $request, ?int $productId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,' . $productId],
            'sku' => ['nullable', 'string', 'max:80', 'unique:products,sku,' . $productId],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'fabric' => ['nullable', 'string', 'max:500'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'gender' => ['required', 'in:women,men,unisex'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'colour' => ['required', 'string', 'max:60'],
            'colour_hex' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort_order' => ['nullable', 'integer'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function syncVariants(Product $product, Request $request): void
    {
        $input = $request->input('variants', []);
        if (! is_array($input) || empty($input)) {
            $input = array_map(fn ($s) => ['size' => $s, 'stock' => 10, 'is_active' => 1],
                ['XS', 'S', 'M', 'L', 'XL']);
        }

        $keepIds = [];
        $seenSizes = [];
        foreach ($input as $row) {
            $size = trim((string) ($row['size'] ?? ''));
            if ($size === '' || isset($seenSizes[$size])) {
                continue;
            }
            $seenSizes[$size] = true;
            $attributes = [
                'size' => $size,
                'sku' => trim((string) ($row['sku'] ?? '')) ?: $product->sku . '-' . Str::slug($size, ''),
                'stock' => max(0, (int) ($row['stock'] ?? 0)),
                'is_active' => ! empty($row['is_active']),
            ];
            $existing = ! empty($row['id']) ? $product->variants()->find($row['id']) : null;
            $conflict = $product->variants()->where('size', $size)
                ->when($existing, fn ($q) => $q->whereKeyNot($existing->id))->first();

            if ($conflict) {
                // Size already exists on another row: fold stock in and drop this duplicate row.
                $conflict->update(['stock' => $conflict->stock + $attributes['stock']]);
                $keepIds[] = $conflict->id;
                continue;
            }
            if ($existing) {
                $existing->update($attributes);
                $keepIds[] = $existing->id;
            } else {
                $keepIds[] = $product->variants()->create($attributes)->id;
            }
        }
        $product->variants()->whereNotIn('id', $keepIds)->delete();
    }
}
