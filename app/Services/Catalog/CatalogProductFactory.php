<?php

namespace App\Services\Catalog;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Tag;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CatalogProductFactory
{
    private int $skuCounter = 1;

    public function __construct(
        private CatalogImagePool $images,
        private Collection $categories,
        private Collection $brands,
    ) {}

    public function create(array $spec): Product
    {
        $category = $this->categories->get($spec['category_slug']);
        if (! $category) {
            throw new \InvalidArgumentException("Unknown category: {$spec['category_slug']}");
        }

        $poolKey = $spec['image_pool'] ?? 'women_kurta';
        $index = $spec['image_index'] ?? 0;
        [$thumb, $hover] = $this->images->pair($poolKey, $index);

        $price = $spec['price'] ?? rand($spec['price_min'] ?? 499, $spec['price_max'] ?? 2999);
        $salePrice = $spec['sale_price'] ?? (rand(0, 100) > 45 ? round($price * (1 - rand(10, 40) / 100)) : null);
        $discount = $salePrice ? (int) round(($price - $salePrice) / $price * 100) : 0;

        $name = $spec['name'];
        $tags = array_values(array_unique(array_map('strtolower', $spec['tags'] ?? [])));

        $product = Product::create([
            'name'              => $name,
            'slug'              => $this->uniqueSlug($name),
            'description'       => $spec['description'] ?? $this->defaultDescription($name, $spec),
            'short_description' => $spec['short_description'] ?? Str::limit($name, 80),
            'category_id'       => $category->id,
            'brand_id'          => $this->brands->get($spec['brand'] ?? 'biba')?->id
                ?? $this->brands->first()?->id,
            'price'             => $price,
            'sale_price'        => $salePrice,
            'discount_percent'  => $discount,
            'stock_quantity'    => $spec['stock'] ?? rand(25, 180),
            'sku'               => 'IMA-' . str_pad($this->skuCounter++, 6, '0', STR_PAD_LEFT),
            'thumbnail'         => $thumb,
            'hover_image'       => $hover,
            'images'            => [$thumb, $hover],
            'sizes'             => $spec['sizes'] ?? ['S', 'M', 'L', 'XL'],
            'colors'            => $spec['colors'] ?? ['Black', 'Blue', 'White'],
            'tags'              => $tags,
            'gender'            => $spec['gender'] ?? 'unisex',
            'product_type'      => $spec['product_type'],
            'subcategory'       => $spec['subcategory'] ?? $spec['product_type'],
            'style'             => $spec['style'] ?? 'casual',
            'dominant_color'    => strtolower($spec['dominant_color'] ?? ($spec['colors'][0] ?? 'multi')),
            'material'          => $spec['material'] ?? 'Cotton',
            'rating'            => $spec['rating'] ?? round(rand(38, 49) / 10, 1),
            'review_count'      => $spec['review_count'] ?? rand(40, 450),
            'sold_count'        => $spec['sold_count'] ?? rand(80, 2200),
            'is_active'         => true,
            'is_featured'       => (bool) ($spec['featured'] ?? false),
            'is_trending'       => (bool) ($spec['trending'] ?? false),
            'is_new_arrival'    => (bool) ($spec['new'] ?? false),
            'image_signature'   => md5($thumb),
        ]);

        $this->syncImages($product, $thumb, $hover, $spec['colors'] ?? []);
        $this->syncTags($product, $tags);
        $this->syncVariants($product, $spec['colors'] ?? [], $spec['sizes'] ?? []);

        return $product;
    }

    private function syncImages(Product $product, string $thumb, string $hover, array $colors): void
    {
        ProductImage::create([
            'product_id'     => $product->id,
            'url'            => $thumb,
            'alt'            => $product->name,
            'sort_order'     => 0,
            'is_primary'     => true,
            'color_variant'  => $colors[0] ?? null,
        ]);
        ProductImage::create([
            'product_id' => $product->id,
            'url'        => $hover,
            'alt'        => $product->name . ' alternate view',
            'sort_order' => 1,
            'is_primary' => false,
        ]);
    }

    private function syncTags(Product $product, array $tagNames): void
    {
        $ids = [];
        foreach ($tagNames as $name) {
            $slug = Str::slug($name);
            $tag = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => ucwords(str_replace('-', ' ', $name)), 'group' => 'catalog']
            );
            $ids[] = $tag->id;
        }
        $product->catalogTags()->sync($ids);
    }

    private function syncVariants(Product $product, array $colors, array $sizes): void
    {
        $i = 0;
        foreach (array_slice($colors, 0, 4) as $color) {
            foreach (array_slice($sizes, 0, 4) as $size) {
                ProductVariant::create([
                    'product_id'       => $product->id,
                    'sku'              => $product->sku . '-' . strtoupper(substr(Str::slug($color, ''), 0, 3) . $size . $i),
                    'color'            => $color,
                    'size'             => $size,
                    'stock_quantity'   => rand(3, 25),
                    'price_adjustment' => 0,
                    'is_active'        => true,
                ]);
                $i++;
                if ($i >= 6) {
                    return;
                }
            }
        }
    }

    private function uniqueSlug(string $name): string
    {
        return Str::slug($name) . '-' . strtolower(Str::random(5));
    }

    private function defaultDescription(string $name, array $spec): string
    {
        $type = $spec['product_type'] ?? 'product';

        return "Shop {$name} at IMA MARKET. Premium {$type} with accurate sizing, quality fabric, and fast delivery. "
            . 'Ideal for ' . ($spec['style'] ?? 'everyday') . ' wear with a polished, marketplace-grade finish.';
    }
}
