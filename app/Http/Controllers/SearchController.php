<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SearchQuery;
use App\Services\SearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(
        private SearchService $searchService
    ) {}

    public function index(Request $request)
    {
        $term = trim($request->input('q', ''));

        if (empty($term)) {
            return redirect()->route('products.index');
        }

        $this->logSearch($term);

        $intent = $this->searchService->detectIntent($term);

        $query = $this->searchService->query($term, [
            'min_price'   => $request->min_price,
            'max_price'   => $request->max_price,
            'gender'      => $request->gender,
            'category_id' => $request->category_id,
        ]);

        $query = $this->searchService->sort($query, $request->sort ?? 'relevance');

        $products = $query->paginate(24)->withQueryString();
        $trendingSearches = SearchQuery::orderByDesc('count')->limit(10)->pluck('query');
        $filterCategories = Category::where('is_active', true)->whereNull('parent_id')->orderBy('sort_order')->get();

        return view('search', compact('products', 'term', 'trendingSearches', 'intent', 'filterCategories'));
    }

    public function autocomplete(Request $request)
    {
        $term = trim($request->input('q', ''));

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $products = $this->searchService->query($term)
            ->orderByDesc('sold_count')
            ->limit(6)
            ->get(['id', 'name', 'slug', 'thumbnail', 'images', 'price', 'sale_price', 'brand_id', 'category_id', 'sold_count']);

        $categories = Category::where('is_active', true)
            ->where('name', 'LIKE', "%{$term}%")
            ->limit(3)
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'products' => $products->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'thumbnail' => $p->display_image,
                'price' => $p->sale_price ?? $p->price,
                'brand' => $p->brand?->name,
                'url' => route('products.show', $p->slug),
            ]),
            'categories' => $categories->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'url' => route('products.category', $c->slug),
            ]),
            'trending' => SearchQuery::orderByDesc('count')->limit(5)->pluck('query'),
        ]);
    }

    private function logSearch(string $term): void
    {
        $existing = SearchQuery::where('query', strtolower($term))->first();
        if ($existing) {
            $existing->increment('count');
        } else {
            SearchQuery::create(['query' => strtolower($term), 'count' => 1]);
        }
    }
}
