<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::marketplaceVisible()->with(['brand', 'category.parent', 'stall']);

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $childIds = $category->children()->pluck('id')->prepend($category->id);
                $query->whereIn('category_id', $childIds);
            }
        }

        if ($request->filled('brand')) {
            $brands = (array) $request->brand;
            $brandIds = Brand::whereIn('slug', $brands)->pluck('id');
            if ($brandIds->isNotEmpty()) {
                $query->whereIn('brand_id', $brandIds);
            }
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('min_price')) {
            $query->where(function($q) use ($request) {
                $q->where('sale_price', '>=', $request->min_price)
                  ->orWhere(function($q2) use ($request) {
                      $q2->whereNull('sale_price')->where('price', '>=', $request->min_price);
                  });
            });
        }

        if ($request->filled('max_price')) {
            $query->where(function($q) use ($request) {
                $q->where('sale_price', '<=', $request->max_price)
                  ->orWhere(function($q2) use ($request) {
                      $q2->whereNull('sale_price')->where('price', '<=', $request->max_price);
                  });
            });
        }

        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        if ($request->boolean('trending')) {
            $query->where('is_trending', true);
        }

        if ($request->boolean('new')) {
            $query->where('is_new_arrival', true);
        }

        switch ($request->sort ?? 'popular') {
            case 'newest': $query->latest(); break;
            case 'price_asc': $query->orderByRaw('COALESCE(sale_price, price) ASC'); break;
            case 'price_desc': $query->orderByRaw('COALESCE(sale_price, price) DESC'); break;
            case 'rating': $query->orderByDesc('rating'); break;
            default: $query->orderByDesc('sold_count'); break;
        }

        $products = $query->paginate(24)->withQueryString();
        $categories = Category::where('is_active', true)->whereNull('parent_id')
            ->with('children')->orderBy('sort_order')->get();
        $brands = Brand::where('is_active', true)->withCount(['products' => fn($q) => $q->active()])->orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->marketplaceVisible()
            ->with(['brand', 'category.parent', 'stall', 'reviews.user'])->firstOrFail();

        $relatedProducts = Product::marketplaceVisible()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'category.parent'])
            ->limit(8)->get();

        $recentlyViewed = $this->getRecentlyViewed($product->id);

        return view('products.show', compact('product', 'relatedProducts', 'recentlyViewed'));
    }

    public function category(string $slug, Request $request)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $childIds = $category->children()->pluck('id')->prepend($category->id);

        $query = Product::marketplaceVisible()
            ->whereIn('category_id', $childIds)
            ->with(['brand', 'category.parent']);

        if ($request->filled('brand')) {
            $brands = (array) $request->brand;
            $brandIds = Brand::whereIn('slug', $brands)->pluck('id');
            if ($brandIds->isNotEmpty()) {
                $query->whereIn('brand_id', $brandIds);
            }
        }

        if ($request->filled('min_price')) {
            $query->where(fn($q) => $q->where('sale_price', '>=', $request->min_price)
                ->orWhere(fn($q2) => $q2->whereNull('sale_price')->where('price', '>=', $request->min_price)));
        }

        if ($request->filled('max_price')) {
            $query->where(fn($q) => $q->where('sale_price', '<=', $request->max_price)
                ->orWhere(fn($q2) => $q2->whereNull('sale_price')->where('price', '<=', $request->max_price)));
        }

        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        switch ($request->sort ?? 'popular') {
            case 'newest': $query->latest(); break;
            case 'price_asc': $query->orderByRaw('COALESCE(sale_price, price) ASC'); break;
            case 'price_desc': $query->orderByRaw('COALESCE(sale_price, price) DESC'); break;
            case 'rating': $query->orderByDesc('rating'); break;
            default: $query->orderByDesc('sold_count'); break;
        }

        $products = $query->paginate(24)->withQueryString();
        $subcategories = $category->children()->where('is_active', true)->get();
        $brands = Brand::whereHas('products', fn($q) => $q->active()->whereIn('category_id', $childIds))
            ->get();

        return view('products.category', compact('category', 'products', 'subcategories', 'brands'));
    }

    public function storeReview(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:100',
            'body' => 'required|string|min:10|max:2000',
        ]);

        $existing = ProductReview::where('product_id', $product->id)
            ->where('user_id', auth()->id())->first();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        $review = ProductReview::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'title' => $request->title,
            'body' => $request->body,
            'verified_purchase' => true,
        ]);

        $avgRating = ProductReview::where('product_id', $product->id)->avg('rating');
        $reviewCount = ProductReview::where('product_id', $product->id)->count();
        $product->update(['rating' => $avgRating, 'review_count' => $reviewCount]);

        return back()->with('success', 'Review submitted successfully!');
    }

    private function getRecentlyViewed(int $currentId): \Illuminate\Support\Collection
    {
        $viewed = session()->get('recently_viewed', []);

        if (!in_array($currentId, $viewed)) {
            array_unshift($viewed, $currentId);
            $viewed = array_slice($viewed, 0, 10);
            session()->put('recently_viewed', $viewed);
        }

        $ids = array_filter($viewed, fn($id) => $id !== $currentId);

        return Product::marketplaceVisible()->whereIn('id', array_slice($ids, 0, 6))
            ->with(['brand'])->get();
    }
}
