@extends('layouts.app')

@section('title', 'Search: ' . $term . ' - IMA MARKET')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl text-white font-semibold">
            Search results for "<span class="text-cyan-400">{{ $term }}</span>"
        </h1>
        <p class="text-gray-400 mt-1">{{ $products->total() }} products found</p>
        @if(!empty($intent))
        <p class="text-sm text-cyan-400/80 mt-2">
            Showing {{ ucfirst($intent['key']) }} only — category-filtered results
        </p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <aside class="lg:col-span-1">
            <form method="GET" action="{{ route('search') }}" class="glass rounded-xl p-4 space-y-4 sticky top-24" style="border:1px solid rgba(255,255,255,0.06);">
                <input type="hidden" name="q" value="{{ $term }}">
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Sort</label>
                    <select name="sort" onchange="this.form.submit()" class="form-input w-full mt-1 text-sm">
                        <option value="relevance" @selected(request('sort', 'relevance') === 'relevance')>Most Relevant</option>
                        <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                        <option value="rating" @selected(request('sort') === 'rating')>Top Rated</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-wide">Gender</label>
                    <select name="gender" class="form-input w-full mt-1 text-sm">
                        <option value="">All</option>
                        <option value="women" @selected(request('gender') === 'women')>Women</option>
                        <option value="men" @selected(request('gender') === 'men')>Men</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-xs text-gray-500">Min ₹</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-input w-full mt-1 text-sm" min="0">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Max ₹</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-input w-full mt-1 text-sm" min="0">
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full text-sm py-2">Apply Filters</button>
            </form>
        </aside>

        <div class="lg:col-span-3">
            @if($trendingSearches->isNotEmpty())
            <div class="mb-6 flex flex-wrap gap-2">
                @foreach($trendingSearches->take(6) as $search)
                <a href="{{ route('search') }}?q={{ urlencode($search) }}" class="text-xs px-3 py-1 rounded-full border border-white/10 text-gray-400 hover:text-cyan-400 hover:border-cyan-400/40 transition">{{ $search }}</a>
                @endforeach
            </div>
            @endif

            @if($products->isEmpty())
            <div class="text-center py-20 glass rounded-2xl">
                <h2 class="text-xl text-gray-400 mb-3">No matching products</h2>
                <p class="text-gray-500 mb-6">Try a different keyword or remove filters</p>
                <a href="{{ route('products.index') }}" class="btn-primary">Browse All</a>
            </div>
            @else
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-10 flex justify-center">{{ $products->links('vendor.pagination.custom') }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
