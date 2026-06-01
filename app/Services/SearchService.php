<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SearchService
{
    private array $intents;

    public function __construct()
    {
        $this->intents = config('search_intents', []);
    }

    public function detectIntent(string $term): ?array
    {
        $normalized = strtolower(trim($term));
        $normalized = preg_replace('/\s+/', ' ', $normalized) ?? $normalized;

        foreach ($this->intents as $key => $intent) {
            foreach ($intent['aliases'] ?? [] as $alias) {
                if ($normalized === $alias || str_contains($normalized, $alias)) {
                    return $this->buildIntent($key, $intent, $normalized);
                }
            }
        }

        // Typo tolerance: levenshtein on primary aliases
        foreach ($this->intents as $key => $intent) {
            foreach ($intent['aliases'] ?? [] as $alias) {
                if (strlen($alias) >= 4 && levenshtein($normalized, $alias) <= 2) {
                    return $this->buildIntent($key, $intent, $normalized);
                }
            }
        }

        return null;
    }

    public function query(string $term, array $filters = []): Builder
    {
        $intent = $this->detectIntent($term);

        $base = Product::marketplaceVisible()->with(['brand', 'category.parent', 'catalogTags', 'gallery']);

        if ($intent) {
            $query = $this->strictIntentQuery($base, $intent, $term);
        } else {
            $query = $this->scoredFallbackQuery($base, $term);
        }

        $this->applyFilters($query, $filters);

        return $query;
    }

    public function sort(Builder $query, string $sort): Builder
    {
        return match ($sort) {
            'newest'     => $query->latest(),
            'price_asc'  => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'rating'     => $query->orderByDesc('rating'),
            default      => $query->orderByDesc('_relevance')->orderByDesc('sold_count'),
        };
    }

    private function strictIntentQuery(Builder $base, array $intent, string $term): Builder
    {
        $categoryIds = $this->resolveCategoryIds($intent['category_slugs']);
        $keywords = $intent['title_keywords'] ?? [];
        $types = $intent['product_types'] ?? [];
        $exclude = $intent['exclude_types'] ?? [];

        return $base
            ->whereIn('category_id', $categoryIds)
            ->when(! empty($exclude), fn ($q) => $q->whereNotIn('product_type', $exclude))
            ->where(function ($q) use ($keywords, $types, $term) {
                foreach ($types as $type) {
                    $q->orWhere('product_type', $type);
                }
                foreach ($keywords as $kw) {
                    $q->orWhere('name', 'LIKE', "%{$kw}%")
                        ->orWhere('subcategory', 'LIKE', "%{$kw}%");
                }
                $q->orWhere('name', 'LIKE', '%' . $term . '%')
                    ->orWhere('tags', 'LIKE', '%' . $term . '%');
            })
            ->selectRaw('products.*, 100 as _relevance');
    }

    private function scoredFallbackQuery(Builder $base, string $term): Builder
    {
        $like = '%' . $term . '%';
        $words = array_filter(explode(' ', strtolower($term)));

        return $base->where(function ($q) use ($like, $words, $term) {
            $q->where('name', 'LIKE', $like)
                ->orWhere('short_description', 'LIKE', $like)
                ->orWhere('product_type', 'LIKE', $like)
                ->orWhere('subcategory', 'LIKE', $like)
                ->orWhere('tags', 'LIKE', $like);

            foreach ($words as $word) {
                if (strlen($word) >= 3) {
                    $q->orWhere('name', 'LIKE', '%' . $word . '%');
                }
            }
        })->selectRaw('products.*, (
            (CASE WHEN name LIKE ? THEN 50 ELSE 0 END) +
            (CASE WHEN product_type LIKE ? THEN 40 ELSE 0 END) +
            (CASE WHEN subcategory LIKE ? THEN 30 ELSE 0 END) +
            (CASE WHEN tags LIKE ? THEN 25 ELSE 0 END) +
            (CASE WHEN short_description LIKE ? THEN 10 ELSE 0 END)
        ) as _relevance', array_fill(0, 5, $like));
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['gender'])) {
            $query->where(fn ($q) => $q->where('gender', $filters['gender'])->orWhere('gender', 'unisex'));
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['min_price'])) {
            $min = $filters['min_price'];
            $query->where(fn ($q) => $q->where('sale_price', '>=', $min)
                ->orWhere(fn ($q2) => $q2->whereNull('sale_price')->where('price', '>=', $min)));
        }

        if (! empty($filters['max_price'])) {
            $max = $filters['max_price'];
            $query->where(fn ($q) => $q->where('sale_price', '<=', $max)
                ->orWhere(fn ($q2) => $q2->whereNull('sale_price')->where('price', '<=', $max)));
        }
    }

    private function buildIntent(string $key, array $intent, string $term): array
    {
        return [
            'key'             => $key,
            'term'            => $term,
            'category_slugs'  => $intent['category_slugs'] ?? [],
            'product_types'   => $intent['product_types'] ?? [],
            'title_keywords'  => $intent['title_keywords'] ?? [],
            'exclude_types'   => $intent['exclude_types'] ?? [],
        ];
    }

    private function resolveCategoryIds(array $slugs): array
    {
        $parents = Category::whereIn('slug', $slugs)->where('is_active', true)->pluck('id')->toArray();
        $children = Category::whereIn('parent_id', $parents)->where('is_active', true)->pluck('id')->toArray();

        return array_values(array_unique(array_merge($parents, $children)));
    }
}
