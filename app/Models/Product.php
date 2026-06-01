<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'short_description', 'category_id', 'brand_id', 'seller_id', 'stall_id',
        'price', 'sale_price', 'gst_percentage', 'discount_percent', 'stock_quantity', 'sku',
        'thumbnail', 'hover_image', 'images', 'sizes', 'colors', 'tags', 'gender',
        'product_type', 'subcategory', 'style', 'dominant_color', 'image_signature',
        'rating', 'review_count', 'sold_count', 'is_active', 'is_featured',
        'is_trending', 'is_new_arrival', 'material', 'weight', 'specifications'
    ];

    protected $casts = [
        'images' => 'array',
        'sizes' => 'array',
        'colors' => 'array',
        'tags' => 'array',
        'specifications' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'is_new_arrival' => 'boolean',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'gst_percentage' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    public function stall(): BelongsTo
    {
        return $this->belongsTo(Stall::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function catalogTags(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tag');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->sale_price ?? $this->price;
    }

    public function getDiscountAmountAttribute(): float
    {
        if ($this->sale_price) {
            return $this->price - $this->sale_price;
        }
        return 0;
    }

    public function getDisplayImageAttribute(): string
    {
        if ($this->relationLoaded('gallery')) {
            $primary = $this->gallery->firstWhere('is_primary', true);
            if ($primary && $this->validImageUrl($primary->url)) {
                return $primary->url;
            }
        }

        return $this->validImageUrl($this->thumbnail)
            ?? $this->firstGalleryImage()
            ?? $this->categoryImageFallback();
    }

    public function getDisplayHoverImageAttribute(): string
    {
        $images = collect($this->images ?? [])
            ->filter(fn ($image) => $this->validImageUrl($image))
            ->unique()
            ->values();

        return $images->first(fn ($image) => $image !== $this->display_image)
            ?? $this->display_image;
    }

    public function getGalleryImagesAttribute(): array
    {
        return collect([$this->display_image, ...($this->images ?? []), $this->display_hover_image])
            ->filter(fn ($image) => $this->validImageUrl($image))
            ->unique()
            ->values()
            ->all();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFromApprovedStalls(Builder $query): Builder
    {
        return $query->whereHas('stall', fn ($q) => $q->approved());
    }

    public function scopeMarketplaceVisible(Builder $query): Builder
    {
        return $query->active()->fromApprovedStalls();
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeTrending(Builder $query): Builder
    {
        return $query->where('is_trending', true);
    }

    public function scopeNewArrivals(Builder $query): Builder
    {
        return $query->where('is_new_arrival', true);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%")
              ->orWhere('short_description', 'LIKE', "%{$term}%")
              ->orWhereHas('category', fn($q) => $q->where('name', 'LIKE', "%{$term}%"))
              ->orWhereHas('brand', fn($q) => $q->where('name', 'LIKE', "%{$term}%"));

            if (DB::connection()->getDriverName() === 'mysql') {
                $q->orWhereRaw('JSON_SEARCH(tags, "one", ?) IS NOT NULL', ["%{$term}%"]);
            } else {
                $q->orWhere('tags', 'LIKE', "%{$term}%");
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    private function firstGalleryImage(): ?string
    {
        return collect($this->images ?? [])->first(fn ($image) => $this->validImageUrl($image));
    }

    private function validImageUrl(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        return trim($url);
    }

    private function categoryImageFallback(): string
    {
        $slug = strtolower($this->category?->slug ?? $this->category?->parent?->slug ?? '');
        $name = strtolower($this->name);

        return match (true) {
            str_contains($slug, 'electronics') || str_contains($slug, 'phone') || str_contains($slug, 'laptop') || str_contains($name, 'phone') || str_contains($name, 'headphone') => 'https://images.pexels.com/photos/356056/pexels-photo-356056.jpeg?auto=compress&cs=tinysrgb&w=800',
            str_contains($slug, 'shoe') || str_contains($name, 'shoe') || str_contains($name, 'sneaker') => 'https://images.pexels.com/photos/2529148/pexels-photo-2529148.jpeg?auto=compress&cs=tinysrgb&w=800',
            str_contains($slug, 'watch') || str_contains($name, 'watch') => 'https://images.pexels.com/photos/190819/pexels-photo-190819.jpeg?auto=compress&cs=tinysrgb&w=800',
            str_contains($slug, 'accessories') || str_contains($slug, 'handbag') || str_contains($name, 'bag') => 'https://images.pexels.com/photos/1152077/pexels-photo-1152077.jpeg?auto=compress&cs=tinysrgb&w=800',
            str_contains($slug, 'beauty') || str_contains($name, 'lipstick') || str_contains($name, 'cream') => 'https://images.pexels.com/photos/2113855/pexels-photo-2113855.jpeg?auto=compress&cs=tinysrgb&w=800',
            str_contains($slug, 'women') || $this->gender === 'women' => 'https://images.pexels.com/photos/1536619/pexels-photo-1536619.jpeg?auto=compress&cs=tinysrgb&w=800',
            default => 'https://images.pexels.com/photos/1183266/pexels-photo-1183266.jpeg?auto=compress&cs=tinysrgb&w=800',
        };
    }
}
