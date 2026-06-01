<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductTaggingService
{
    private array $typePatterns = [
        'crop-top' => ['crop top', 'crop-top', 'croptop'],
        'top'      => [' top ', 'blouse', 'camisole', 'tank top', 'halter'],
        'kurti'    => ['kurti', 'kurta', 'anarkali'],
        'dress'    => ['dress', 'maxi', 'gown', 'frock'],
        'saree'    => ['saree', 'sari'],
        'tshirt'   => ['t-shirt', 'tshirt', ' tee '],
        'shirt'    => ['shirt', 'formal shirt'],
        'jeans'    => ['jeans', 'denim'],
        'hoodie'   => ['hoodie', 'sweatshirt', 'jacket'],
        'shoes'    => ['shoe', 'sneaker', 'sandal', 'boot', 'loafer', 'heel'],
        'watch'    => ['watch', 'smartwatch'],
        'bag'      => ['handbag', ' tote ', 'clutch', 'backpack', 'purse'],
    ];

    private array $styleWords = ['casual', 'formal', 'ethnic', 'western', 'party', 'sports', 'streetwear', 'traditional'];

    public function enrichProduct(Product $product): void
    {
        $name = strtolower($product->name);
        $tags = array_map('strtolower', $product->tags ?? []);
        $colors = array_map('strtolower', $product->colors ?? []);

        $productType = $product->product_type;
        foreach ($this->typePatterns as $type => $patterns) {
            foreach ($patterns as $pattern) {
                if (str_contains($name, trim($pattern))) {
                    $productType = $type;
                    $tags[] = $type;
                    break 2;
                }
            }
        }

        $subcategory = $product->subcategory ?? $this->inferSubcategory($productType, $product->category?->slug);
        $style = $product->style;
        foreach ($this->styleWords as $word) {
            if (str_contains($name, $word)) {
                $style = $word;
                $tags[] = $word;
            }
        }

        if ($product->gender && $product->gender !== 'unisex') {
            $tags[] = $product->gender;
        }

        foreach ($colors as $c) {
            $tags[] = $c;
        }

        if ($product->category?->name) {
            $tags[] = Str::slug($product->category->name, '-');
        }

        $dominantColor = $product->dominant_color ?? ($colors[0] ?? null);

        $product->update([
            'product_type'    => $productType,
            'subcategory'     => $subcategory,
            'style'           => $style,
            'dominant_color'  => $dominantColor,
            'tags'            => array_values(array_unique(array_filter($tags))),
        ]);
    }

    public function enrichAll(): int
    {
        $count = 0;
        Product::chunk(100, function ($products) use (&$count) {
            foreach ($products as $product) {
                $this->enrichProduct($product);
                $count++;
            }
        });

        return $count;
    }

    private function inferSubcategory(?string $type, ?string $catSlug): ?string
    {
        if (! $type) {
            return null;
        }

        return match ($type) {
            'crop-top' => 'crop-tops',
            'top'      => 'tops',
            'kurti'    => 'kurtas',
            'dress'    => 'dresses',
            'shoes'    => str_contains($catSlug ?? '', 'sneaker') ? 'sneakers' : 'footwear',
            default    => Str::slug($type, '-'),
        };
    }
}
