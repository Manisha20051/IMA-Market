<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $baseProductQuery = fn () => Product::marketplaceVisible()->with(['brand', 'category.parent', 'stall']);

        $featuredProducts = $baseProductQuery()->featured()
            ->orderByDesc('rating')->limit(12)->get();

        $trendingProducts = $baseProductQuery()->trending()
            ->orderByDesc('sold_count')->limit(12)->get();

        $newArrivals = $baseProductQuery()->newArrivals()
            ->latest()->limit(12)->get();

        $bestSellers = $baseProductQuery()
            ->orderByDesc('sold_count')
            ->limit(12)
            ->get();

        $electronicsProducts = $this->categoryProducts($baseProductQuery, ['electronics']);
        $fashionProducts = $baseProductQuery()
            ->where(function ($query) {
                $query->whereIn('gender', ['men', 'women'])
                    ->orWhereHas('category', fn ($category) => $category
                        ->whereIn('slug', ['men', 'women'])
                        ->orWhereHas('parent', fn ($parent) => $parent->whereIn('slug', ['men', 'women'])));
            })
            ->orderByDesc('sold_count')
            ->limit(12)
            ->get();

        $beautyProducts = $this->categoryProducts($baseProductQuery, ['beauty', 'beauty-personal-care']);
        $shoesProducts = $this->categoryProducts($baseProductQuery, ['shoes', 'footwear']);
        $watchesProducts = $this->categoryProducts($baseProductQuery, ['watches']);
        $accessoryProducts = $this->categoryProducts($baseProductQuery, ['accessories']);

        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->get();

        $featuredBrands = Brand::where('is_featured', true)->where('is_active', true)->get();

        $featuredStalls = Stall::public()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->whereHas('products', fn ($q) => $q->marketplaceVisible())
            ->orderByDesc('rating')
            ->orderByDesc('products_count')
            ->limit(8)
            ->get();

        return view('home', compact(
            'featuredProducts', 'trendingProducts', 'newArrivals',
            'categories', 'featuredBrands',
            'bestSellers', 'electronicsProducts', 'fashionProducts',
            'beautyProducts', 'shoesProducts', 'watchesProducts', 'accessoryProducts',
            'featuredStalls'
        ));
    }

    private function categoryProducts(callable $baseQuery, array $slugs)
    {
        return $baseQuery()
            ->whereHas('category', fn ($query) => $query
                ->whereIn('slug', $slugs)
                ->orWhereHas('parent', fn ($parent) => $parent->whereIn('slug', $slugs)))
            ->orderByDesc('rating')
            ->limit(12)
            ->get();
    }
}
