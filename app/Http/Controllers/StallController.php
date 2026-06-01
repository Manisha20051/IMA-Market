<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stall;
use Illuminate\Http\Request;

class StallController extends Controller
{
    public function index(Request $request)
    {
        $query = Stall::public()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->orderByDesc('verified')
            ->orderByDesc('rating')
            ->orderByDesc('products_count');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $stalls = $query->paginate(24)->withQueryString();

        $categories = Stall::public()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('stalls.index', compact('stalls', 'categories'));
    }

    public function show(string $slug, Request $request)
    {
        $stall = Stall::public()->where('slug', $slug)->firstOrFail();

        $query = Product::marketplaceVisible()
            ->where('stall_id', $stall->id)
            ->with(['brand', 'category']);

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'  => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
                'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
                'newest'     => $query->latest(),
                'rating'     => $query->orderByDesc('rating'),
                default      => $query->orderByDesc('sold_count'),
            };
        } else {
            $query->orderByDesc('sold_count');
        }

        $products = $query->paginate(24)->withQueryString();

        $reviews = $stall->reviews()
            ->with('user')
            ->latest()
            ->limit(10)
            ->get();

        $isFollowing = $stall->isFollowedBy(auth()->user());

        return view('stalls.show', compact('stall', 'products', 'reviews', 'isFollowing'));
    }
}
