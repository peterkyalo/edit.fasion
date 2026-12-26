<?php

namespace App\Http\Controllers\Store;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController
{
    public function women(Request $request): View
    {
        return $this->index($request, 'gender', 'women');
    }

    public function men(Request $request): View
    {
        return $this->index($request, 'gender', 'men');
    }

    public function newIn(Request $request): View
    {
        return $this->index($request, 'new');
    }

    public function sale(Request $request): View
    {
        return $this->index($request, 'sale');
    }

    public function search(Request $request): View
    {
        return $this->index($request, 'search');
    }

    public function category(Request $request, Category $category): View
    {
        return $this->index($request, 'category', $category->slug);
    }

    public function brand(Request $request, Brand $brand): View
    {
        return $this->index($request, 'brand', $brand->slug);
    }

    public function index(Request $request, ?string $mode = null, ?string $slug = null): View
    {
        $query = Product::active()->with(['images', 'brand', 'category', 'variants']);
        $heading = 'Shop All';
        $subheading = 'Your next favourite piece is here. Explore the full EDIT. collection.';
        $breadcrumbs = [['label' => 'Home', 'url' => '/']];
        $baseUrl = '/shop';
        $gender = null;
        $category = null;
        $brand = null;

        if ($mode === 'gender' && in_array($slug, ['women', 'men'])) {
            $gender = $slug;
            $query->forGender($gender);
            $heading = $gender === 'women' ? 'Women' : 'Men';
            $subheading = $gender === 'women'
                ? 'New-season fits, everyday staples and the pieces you will live in.'
                : 'Sharp layers, relaxed essentials and denim built to last.';
            $baseUrl = '/' . $gender;
        } elseif ($mode === 'new') {
            $query->where('is_new', true);
            $heading = 'New In';
            $subheading = 'Fresh drops added every week. Be first to wear the latest.';
            $baseUrl = '/new-in';
        } elseif ($mode === 'sale') {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
            $heading = 'Sale';
            $subheading = 'Great styles, better prices. Grab them before they go.';
            $baseUrl = '/sale';
        } elseif ($mode === 'category') {
            $category = Category::active()->where('slug', $slug)->firstOrFail();
            $query->where('category_id', $category->id);
            $heading = $category->name;
            $subheading = $category->description;
            $gender = $category->gender !== 'unisex' ? $category->gender : null;
            $baseUrl = '/category/' . $category->slug;
            $breadcrumbs[] = ['label' => ucfirst($category->gender), 'url' => '/' . $category->gender];
        } elseif ($mode === 'brand') {
            $brand = Brand::active()->where('slug', $slug)->firstOrFail();
            $query->where('brand_id', $brand->id);
            $heading = $brand->name;
            $subheading = $brand->description;
            $baseUrl = '/brands/' . $brand->slug;
            $breadcrumbs[] = ['label' => 'Brands', 'url' => '/brands'];
        } elseif ($mode === 'search') {
            $q = trim((string) $request->get('q', ''));
            if ($q !== '') {
                $query->where(function ($qb) use ($q) {
                    $qb->where('name', 'like', "%{$q}%")
                        ->orWhere('colour', 'like', "%{$q}%")
                        ->orWhere('short_description', 'like', "%{$q}%")
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
                });
            }
            $heading = $q !== '' ? "Search: “{$q}”" : 'Search';
            $subheading = $q !== '' ? 'Results matching your search.' : 'Type an item, brand or style into the search bar above.';
            $baseUrl = '/search';
        }

        // Apply interactive filters
        $size = $request->get('size');
        if ($size) {
            $sizes = is_array($size) ? $size : explode(',', $size);
            $query->whereHas('variants', fn ($v) => $v->whereIn('size', $sizes)->where('stock', '>', 0)->where('is_active', true));
        }
        $colour = $request->get('colour');
        if ($colour) {
            $query->whereIn('colour', array_values((array) $colour));
        }
        $brandFilter = $request->get('brand');
        if ($brandFilter) {
            $query->whereHas('brand', fn ($b) => $b->whereIn('slug', (array) $brandFilter));
        }
        $minPrice = $request->get('min_price');
        if (is_numeric($minPrice)) {
            $query->where('price', '>=', (float) $minPrice);
        }
        $maxPrice = $request->get('max_price');
        if (is_numeric($maxPrice)) {
            $query->where('price', '<=', (float) $maxPrice);
        }
        $onlySale = $request->boolean('sale');
        if ($onlySale && $mode !== 'sale') {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
        }
        $onlyNew = $request->boolean('new') || $request->boolean('is_new');
        if ($onlyNew && $mode !== 'new') {
            $query->where('is_new', true);
        }

        $sort = $request->get('sort', 'featured');
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->orderByDesc('created_at'),
            'popular' => $query->orderByDesc('views_count'),
            'discount' => $query->orderByDesc(\DB::raw('(compare_at_price - price)')),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order'),
        };

        $products = $query->paginate(24)->withQueryString();

        // Facet options
        $facetScope = Product::active();
        if ($gender) {
            $facetScope->forGender($gender);
        }
        $colours = (clone $facetScope)->select('colour')->distinct()->orderBy('colour')->pluck('colour');
        $availableSizes = \App\Models\ProductVariant::where('stock', '>', 0)->where('is_active', true)
            ->distinct()->orderBy('size')->pluck('size');
        $facets = [
            'colours' => $colours,
            'sizes' => $availableSizes,
            'brands' => Brand::active()->orderBy('name')->get(['id', 'name', 'slug']),
            'categories' => Category::active()->when($gender, fn ($q) => $q->where(fn ($c) => $c->where('gender', $gender)->orWhere('gender', 'unisex')))->orderBy('sort_order')->get(),
            'max_price' => (float) (clone $facetScope)->max('price'),
        ];

        $activeFilters = array_filter([
            'size' => $size,
            'colour' => $colour,
            'brand' => $brandFilter,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'sale' => $onlySale,
            'new' => $onlyNew,
        ], fn ($v) => $v !== null && $v !== '' && $v !== false);

        $breadcrumbs[] = ['label' => $heading, 'url' => null];

        return view('store.catalog', compact(
            'products', 'heading', 'subheading', 'breadcrumbs', 'baseUrl', 'facets',
            'activeFilters', 'sort', 'category', 'brand', 'gender', 'mode'
        ));
    }

    public function brands(): View
    {
        $brands = Brand::active()->withCount('products')->orderBy('name')->get();
        return view('store.brands', compact('brands'));
    }
}
