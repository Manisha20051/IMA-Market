<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Production-grade category-aware visual search.
 * Strict category gating prevents cross-category noise (e.g. crop-top → phones).
 */
class VisualSearchService
{
    public const MIN_SCORE = 12;
    public const MIN_CONFIDENCE_PERCENT = 28;
    public const MAX_RESULTS = 24;

    private array $superTypes;

    private array $colorMap = [
        'red'    => ['red', 'maroon', 'crimson', 'burgundy', 'wine'],
        'blue'   => ['blue', 'navy', 'indigo', 'cobalt', 'royal blue', 'denim'],
        'green'  => ['green', 'olive', 'mint', 'sage', 'forest green', 'khaki'],
        'black'  => ['black', 'charcoal', 'dark'],
        'white'  => ['white', 'cream', 'ivory', 'off-white', 'ecru'],
        'yellow' => ['yellow', 'gold', 'mustard', 'lemon', 'amber'],
        'pink'   => ['pink', 'rose', 'blush', 'fuchsia', 'magenta', 'hot pink'],
        'orange' => ['orange', 'rust', 'coral', 'peach', 'terracotta'],
        'purple' => ['purple', 'violet', 'lavender', 'lilac', 'mauve'],
        'brown'  => ['brown', 'tan', 'camel', 'beige', 'khaki', 'chocolate'],
        'grey'   => ['grey', 'gray', 'silver', 'ash'],
    ];

    /** Scoring weights (priority order per spec). */
    private const W_CATEGORY      = 40;
    private const W_SUBCATEGORY   = 28;
    private const W_GENDER        = 18;
    private const W_TAG           = 14;
    private const W_COLOR         = 12;
    private const W_TITLE         = 22;
    private const W_DESCRIPTION   = 8;
    private const W_TYPE_MATCH    = 25;
    private const W_POPULARITY    = 4;

    public function __construct()
    {
        $this->superTypes = config('visual_search.super_types', []);
    }

    public function analyze(UploadedFile $file, ?string $userHint = null): array
    {
        $path = $file->getRealPath();
        $mime = $file->getMimeType();
        $filename = $this->normalizeFilename($file->getClientOriginalName());

        $colors = $this->detectDominantColors($path, $mime);
        $visual = $this->analyzeImageVisuals($path, $mime);

        $typeScores = $this->scoreSuperTypes($filename, $visual, $colors, $userHint);

        if (empty($typeScores)) {
            $typeScores = $this->fashionFallbackScores($visual);
        }

        arsort($typeScores);
        $winnerType = array_key_first($typeScores);
        $topScore = reset($typeScores);
        $secondScore = count($typeScores) > 1 ? array_values($typeScores)[1] : 0;

        $typeDef = $this->superTypes[$winnerType] ?? $this->superTypes['top'];
        $confidencePercent = $this->confidencePercent($topScore, $secondScore, $filename, $userHint);

        return [
            'super_type'          => $winnerType,
            'cat_slugs'           => $typeDef['cat_slugs'] ?? ['women'],
            'name_terms'          => $typeDef['name_terms'] ?? [],
            'product_types'       => $typeDef['product_types'] ?? [$winnerType],
            'subcategories'       => $typeDef['subcategories'] ?? [],
            'styles'              => $typeDef['styles'] ?? [],
            'label'               => $typeDef['label'] ?? 'Fashion',
            'gender'              => $typeDef['gender'] ?? null,
            'colors'              => $colors,
            'confidence'          => $confidencePercent >= 55 ? 'high' : ($confidencePercent >= 35 ? 'medium' : 'low'),
            'confidence_percent'  => $confidencePercent,
            'filename'            => $filename,
            'visual'              => $visual,
            'keywords'            => array_values(array_unique(array_merge(
                array_slice($typeDef['name_terms'] ?? [], 0, 4),
                $colors
            ))),
        ];
    }

    public function search(array $detection): array
    {
        $products = $this->findAndScoreProducts($detection);

        if ($products->isEmpty()) {
            if (($detection['confidence_percent'] ?? 0) >= 35) {
                $products = $this->fallbackSearch($detection);
            }
        }

        $topScore = (int) ($products->first()?->_score ?? 0);
        $maxPossible = 180;
        $topPercent = $topScore > 0 ? min(99, (int) round(($topScore / $maxPossible) * 100)) : 0;

        $meetsThreshold = $topScore >= self::MIN_SCORE
            && ($detection['confidence_percent'] ?? 0) >= 40;

        if (! $meetsThreshold || $products->isEmpty()) {
            return [
                'products'           => collect(),
                'low_confidence'     => true,
                'message'            => 'No similar products found. Please try another image.',
                'top_match_percent'  => $topPercent,
            ];
        }

        $ranked = $products->values();
        $ranked->each(function ($p, $i) use ($topScore) {
            $p->_match_percent = $topScore > 0
                ? max(42, min(99, (int) round(($p->_score / $topScore) * 95)))
                : 0;
            $p->_is_best_match = $i === 0;
        });

        return [
            'products'          => $ranked,
            'low_confidence'    => false,
            'message'           => null,
            'top_match_percent' => $topPercent,
        ];
    }

    private function findAndScoreProducts(array $detection): Collection
    {
        $categoryIds = $this->resolveCategoryIds($detection['cat_slugs'] ?? []);

        if (empty($categoryIds)) {
            return collect();
        }

        $query = Product::marketplaceVisible()
            ->with(['brand', 'category.parent'])
            ->whereIn('category_id', $categoryIds);

        $gender = $detection['gender'] ?? null;
        if ($gender === 'men') {
            $query->where(fn ($q) => $q->where('gender', 'men')->orWhere('gender', 'unisex'));
        } elseif ($gender === 'women') {
            $query->where(fn ($q) => $q->where('gender', 'women')->orWhere('gender', 'unisex'));
        }

        $pool = $query->orderByDesc('sold_count')->orderByDesc('rating')->limit(150)->get();

        $nameTerms = $detection['name_terms'] ?? [];
        $colors = $detection['colors'] ?? [];
        $productTypes = $detection['product_types'] ?? [];
        $subcategories = $detection['subcategories'] ?? [];
        $styles = $detection['styles'] ?? [];
        $catSlugs = $detection['cat_slugs'] ?? [];

        return $pool
            ->map(function ($product) use ($nameTerms, $colors, $gender, $productTypes, $subcategories, $styles, $catSlugs, $detection) {
                $score = 0;
                $breakdown = [];

                $productName = strtolower($product->name);
                $productDesc = strtolower(($product->short_description ?? '') . ' ' . ($product->description ?? ''));
                $fullText = $productName . ' ' . $productDesc;
                $productTags = array_map('strtolower', $product->tags ?? []);
                $productColors = array_map('strtolower', $product->colors ?? []);

                $catSlug = strtolower($product->category?->slug ?? '');
                $parentSlug = strtolower($product->category?->parent?->slug ?? '');

                if (in_array($catSlug, $catSlugs, true) || in_array($parentSlug, $catSlugs, true)) {
                    $score += self::W_CATEGORY;
                    $breakdown[] = 'category';
                }

                if ($product->subcategory && in_array($product->subcategory, $subcategories, true)) {
                    $score += self::W_SUBCATEGORY;
                    $breakdown[] = 'subcategory';
                } elseif ($product->product_type && in_array($product->product_type, $productTypes, true)) {
                    $score += (int) (self::W_SUBCATEGORY * 0.85);
                    $breakdown[] = 'product_type';
                }

                if ($product->product_type && in_array($product->product_type, $productTypes, true)) {
                    $score += self::W_TYPE_MATCH;
                }

                if ($gender && $product->gender === $gender) {
                    $score += self::W_GENDER;
                } elseif ($gender && $product->gender === 'unisex') {
                    $score += (int) (self::W_GENDER * 0.5);
                }

                foreach ($nameTerms as $term) {
                    $term = strtolower($term);
                    if (str_contains($productName, $term)) {
                        $score += self::W_TITLE;
                        $breakdown[] = 'title';
                        break;
                    }
                    if (str_contains($productDesc, $term)) {
                        $score += self::W_DESCRIPTION;
                        break;
                    }
                }

                foreach ($nameTerms as $term) {
                    $term = strtolower($term);
                    foreach ($productTags as $tag) {
                        if (str_contains($tag, $term) || str_contains($term, $tag)) {
                            $score += self::W_TAG;
                            $breakdown[] = 'tag';
                            break 2;
                        }
                    }
                }

                if ($product->style && in_array($product->style, $styles, true)) {
                    $score += (int) (self::W_TAG * 0.8);
                }

                foreach ($colors as $detectedColor) {
                    $matched = false;
                    if ($product->dominant_color === $detectedColor) {
                        $score += self::W_COLOR;
                        $matched = true;
                    }
                    foreach ($this->colorMap[$detectedColor] ?? [] as $variant) {
                        foreach ($productColors as $pc) {
                            if (str_contains($pc, $variant)) {
                                $score += self::W_COLOR;
                                $matched = true;
                                break 2;
                            }
                        }
                        if (str_contains($fullText, $variant)) {
                            $score += (int) (self::W_COLOR * 0.7);
                            $matched = true;
                            break;
                        }
                    }
                    if ($matched) {
                        $breakdown[] = 'color';
                    }
                }

                $score += min(self::W_POPULARITY * (int) floor($product->sold_count / 2000), 8);
                if ($product->rating > 3.5) {
                    $score += (int) (($product->rating - 3.5) * 2);
                }

                $product->_score = $score;
                $product->_breakdown = array_unique($breakdown);

                return $product;
            })
            ->filter(fn ($p) => $p->_score >= self::MIN_SCORE)
            ->sortByDesc('_score')
            ->take(self::MAX_RESULTS)
            ->values();
    }

    private function fallbackSearch(array $detection): Collection
    {
        $categoryIds = $this->resolveCategoryIds($detection['cat_slugs'] ?? []);
        if (empty($categoryIds)) {
            return collect();
        }

        $keywords = $detection['keywords'] ?? [];
        $colors = $detection['colors'] ?? [];

        $query = Product::marketplaceVisible()
            ->with(['brand', 'category'])
            ->whereIn('category_id', $categoryIds);

        if (! empty($keywords)) {
            $term = $keywords[0];
            $query->where(function ($q) use ($term, $colors) {
                $q->where('name', 'like', "%{$term}%");
                if (! empty($colors[0])) {
                    $q->orWhere('dominant_color', $colors[0])
                        ->orWhere('tags', 'like', '%' . $colors[0] . '%');
                }
            });
        }

        return $query->orderByDesc('rating')->limit(self::MAX_RESULTS)->get()
            ->map(function ($p) {
                $p->_score = self::MIN_SCORE;
                $p->_match_percent = 45;
                $p->_is_best_match = false;

                return $p;
            });
    }

    private function resolveCategoryIds(array $catSlugs): array
    {
        if (empty($catSlugs)) {
            return [];
        }

        $parents = Category::whereIn('slug', $catSlugs)->where('is_active', true)->pluck('id')->toArray();
        $children = Category::whereIn('parent_id', $parents)->where('is_active', true)->pluck('id')->toArray();

        return array_values(array_unique(array_merge($parents, $children)));
    }

    private function scoreSuperTypes(string $filename, array $visual, array $colors, ?string $userHint): array
    {
        $scores = [];

        if ($userHint && isset($this->superTypes[$userHint])) {
            $scores[$userHint] = 100;
        }

        foreach ($this->superTypes as $typeName => $typeDef) {
            $score = $scores[$typeName] ?? 0;

            foreach ($typeDef['triggers'] ?? [] as $trigger) {
                if (str_contains($filename, $trigger)) {
                    $score += strlen($trigger) * 2;
                }
            }

            foreach ($typeDef['visual_signals'] ?? [] as $signal => $points) {
                if (! empty($visual[$signal])) {
                    $score += $points;
                }
            }

            if (! empty($typeDef['color_bias']) && ! empty($colors)) {
                foreach ($colors as $c) {
                    if (in_array($c, $typeDef['color_bias'], true)) {
                        $score += 2;
                    }
                }
            }

            if ($score > 0) {
                $scores[$typeName] = $score;
            }
        }

        if (str_contains($filename, 'camera-capture') || str_contains($filename, 'image')) {
            $this->applyCameraCaptureBias($scores, $visual);
        }

        return $scores;
    }

    private function applyCameraCaptureBias(array &$scores, array $visual): void
    {
        $fashionTypes = ['top', 'dress', 'kurti', 'tshirt', 'shirt', 'jeans', 'hoodie', 'saree'];
        foreach ($fashionTypes as $type) {
            $scores[$type] = ($scores[$type] ?? 0) + 4;
        }

        if (! empty($visual['is_portrait']) && empty($visual['is_wide_screen'])) {
            $scores['top'] = ($scores['top'] ?? 0) + 8;
            $scores['dress'] = ($scores['dress'] ?? 0) + 6;
            $scores['kurti'] = ($scores['kurti'] ?? 0) + 6;
        }

        if (! empty($visual['is_footwear_shape'])) {
            $scores['shoes'] = ($scores['shoes'] ?? 0) + 25;
            foreach ($fashionTypes as $type) {
                unset($scores[$type]);
            }
        }

        if (! empty($visual['is_watch_like'])) {
            $scores['watch'] = ($scores['watch'] ?? 0) + 20;
        }

        // Never bias electronics on camera alone
        if (isset($scores['electronics']) && ($scores['electronics'] ?? 0) < 15) {
            unset($scores['electronics']);
        }
        if (isset($scores['accessories']) && ($scores['accessories'] ?? 0) < 12) {
            $scores['accessories'] = max(0, ($scores['accessories'] ?? 0) - 8);
        }
    }

    private function fashionFallbackScores(array $visual): array
    {
        if (! empty($visual['is_footwear_shape'])) {
            return ['shoes' => 20];
        }
        if (! empty($visual['is_watch_like'])) {
            return ['watch' => 18];
        }
        if (! empty($visual['is_wide_screen']) && ! empty($visual['dark_ratio_high'])) {
            return ['electronics' => 15];
        }

        return [
            'top'    => 10,
            'dress'  => 8,
            'kurti'  => 8,
            'tshirt' => 7,
        ];
    }

    private function confidencePercent(int $top, int $second, string $filename, ?string $hint): int
    {
        if ($hint) {
            return 85;
        }
        if (! str_contains($filename, 'camera-capture') && $top >= 12) {
            return min(95, 50 + $top);
        }
        $gap = $top - $second;
        $base = 32 + min(40, $gap * 3) + min(20, (int) ($top / 2));

        return min(92, max(18, $base));
    }

    private function normalizeFilename(string $name): string
    {
        $base = strtolower(pathinfo($name, PATHINFO_FILENAME));

        return preg_replace('/[^a-z0-9\s]/', ' ', $base) ?? $base;
    }

    private function analyzeImageVisuals(string $path, string $mime): array
    {
        [$w, $h] = @getimagesize($path) ?: [0, 0];
        if ($w < 1 || $h < 1) {
            return [];
        }

        $ratio = round($h / $w, 2);
        $visual = [
            'width'           => $w,
            'height'          => $h,
            'aspect_ratio'    => $ratio,
            'is_portrait'     => $ratio > 1.15,
            'is_squareish'    => $ratio >= 0.85 && $ratio <= 1.2,
            'is_wide_screen'  => $w > $h && ($w / $h) > 1.45,
            'is_footwear_shape' => $ratio >= 0.65 && $ratio <= 1.1 && $w >= 400,
            'is_watch_like'   => $ratio >= 0.9 && $ratio <= 1.15 && $w < 900,
        ];

        if (! extension_loaded('gd')) {
            return $visual;
        }

        $img = $this->loadImage($path, $mime);
        if (! $img) {
            return $visual;
        }

        $stats = $this->sampleImageStats($img, $w, $h);
        imagedestroy($img);

        $visual = array_merge($visual, $stats);
        $visual['is_footwear_shape'] = $visual['is_footwear_shape']
            || ($visual['bottom_weight_high'] ?? false) && ($visual['is_squareish'] ?? false);
        $visual['is_watch_like'] = ($visual['is_watch_like'] ?? false)
            && ($visual['center_detail_high'] ?? false);

        return $visual;
    }

    private function sampleImageStats($img, int $w, int $h): array
    {
        $dark = 0;
        $bright = 0;
        $saturated = 0;
        $total = 0;
        $bottomDark = 0;
        $bottomTotal = 0;
        $centerVariance = 0;
        $centerSamples = [];

        $marginX = (int) ($w * 0.1);
        $marginY = (int) ($h * 0.1);
        $stepX = max(1, (int) (($w - 2 * $marginX) / 8));
        $stepY = max(1, (int) (($h - 2 * $marginY) / 8));

        for ($x = $marginX; $x < $w - $marginX; $x += $stepX) {
            for ($y = $marginY; $y < $h - $marginY; $y += $stepY) {
                $rgb = imagecolorat($img, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $brightness = ($r + $g + $b) / 3;
                $max = max($r, $g, $b);
                $min = min($r, $g, $b);
                $saturation = $max > 0 ? ($max - $min) / $max : 0;

                $total++;
                if ($brightness < 60) {
                    $dark++;
                }
                if ($brightness > 200) {
                    $bright++;
                }
                if ($saturation > 0.35 && $brightness > 40 && $brightness < 220) {
                    $saturated++;
                }

                if ($y > $h * 0.65) {
                    $bottomTotal++;
                    if ($brightness < 80) {
                        $bottomDark++;
                    }
                }

                if ($x > $w * 0.3 && $x < $w * 0.7 && $y > $h * 0.25 && $y < $h * 0.75) {
                    $centerSamples[] = $saturation;
                }
            }
        }

        if (count($centerSamples) > 2) {
            $avg = array_sum($centerSamples) / count($centerSamples);
            foreach ($centerSamples as $s) {
                $centerVariance += abs($s - $avg);
            }
            $centerVariance /= count($centerSamples);
        }

        return [
            'dark_ratio_high'      => $total > 0 && ($dark / $total) > 0.35,
            'bright_ratio_high'    => $total > 0 && ($bright / $total) > 0.4,
            'colorful'             => $total > 0 && ($saturated / $total) > 0.25,
            'bottom_weight_high'   => $bottomTotal > 0 && ($bottomDark / $bottomTotal) > 0.3,
            'center_detail_high'   => $centerVariance > 0.12,
        ];
    }

    private function detectDominantColors(string $path, string $mime): array
    {
        if (! extension_loaded('gd')) {
            return [];
        }

        $img = $this->loadImage($path, $mime);
        if (! $img) {
            return [];
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $counts = [];
        $marginX = (int) ($w * 0.1);
        $marginY = (int) ($h * 0.1);
        $stepX = max(1, (int) (($w - 2 * $marginX) / 6));
        $stepY = max(1, (int) (($h - 2 * $marginY) / 6));

        for ($x = $marginX; $x < $w - $marginX; $x += $stepX) {
            for ($y = $marginY; $y < $h - $marginY; $y += $stepY) {
                $rgb = imagecolorat($img, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $name = $this->rgbToColorName($r, $g, $b);
                if ($name !== 'white') {
                    $counts[$name] = ($counts[$name] ?? 0) + 1;
                }
            }
        }

        imagedestroy($img);
        arsort($counts);

        return array_keys(array_slice($counts, 0, 3));
    }

    private function loadImage(string $path, string $mime)
    {
        return match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
            'image/gif' => @imagecreatefromgif($path),
            default => null,
        };
    }

    private function rgbToColorName(int $r, int $g, int $b): string
    {
        $brightness = ($r + $g + $b) / 3;
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);

        if ($brightness > 210) {
            return 'white';
        }
        if ($brightness < 45) {
            return 'black';
        }
        if ($max - $min < 35) {
            return 'grey';
        }

        if ($r > $g && $r > $b) {
            return ($g > 130 && $b < 100) ? 'orange' : (($b > 100) ? 'purple' : 'red');
        }
        if ($g > $r && $g > $b) {
            return ($r > 130) ? 'yellow' : 'green';
        }
        if ($b > $r && $b > $g) {
            return ($r > 130) ? 'purple' : 'blue';
        }

        return 'grey';
    }
}
