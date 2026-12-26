<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'sku', 'short_description', 'description', 'fabric',
        'category_id', 'brand_id', 'gender', 'price', 'compare_at_price', 'cost',
        'colour', 'colour_hex', 'is_new', 'is_featured', 'is_active', 'sort_order', 'views_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'cost' => 'decimal:2',
            'is_new' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'views_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (empty($product->slug)) {
                $base = Str::slug($product->name);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($product->id)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $product->slug = $slug;
            }
            if (empty($product->sku)) {
                $product->sku = 'ED-' . strtoupper(Str::random(8));
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('size');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForGender($query, ?string $gender)
    {
        if (! $gender || ! in_array($gender, ['women', 'men'])) {
            return $query;
        }
        return $query->where(fn ($q) => $q->where('gender', $gender)->orWhere('gender', 'unisex'));
    }

    public function primaryImage(): ?ProductImage
    {
        return $this->images->sortBy('sort_order')->first();
    }

    public function getImageUrlAttribute(): string
    {
        $img = $this->primaryImage();
        return image_url($img?->path);
    }

    public function getIsOnSaleAttribute(): bool
    {
        return $this->compare_at_price !== null && $this->compare_at_price > $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        if (! $this->is_on_sale) {
            return 0;
        }
        return (int) round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
    }

    public function getTotalStockAttribute(): int
    {
        return (int) $this->variants->sum('stock');
    }

    public function getSizesAttribute(): array
    {
        return $this->variants->where('is_active', true)->pluck('size')->all();
    }
}
