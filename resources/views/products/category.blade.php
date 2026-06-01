@extends('layouts.app')

@section('title', $category->name . ' - IMA MARKET')

@section('content')
<header class="relative overflow-hidden border-b border-white/10 bg-slate-950">
    @if($category->banner_image || $category->image)
        <img src="{{ $category->banner_image ?? $category->image }}" alt="{{ $category->name }}" class="absolute inset-0 h-full w-full object-cover opacity-35">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-black via-black/70 to-black/30"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <nav class="mb-5 flex items-center gap-2 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-cyan-300">Home</a>
            <span>/</span>
            <span class="text-white">{{ $category->name }}</span>
        </nav>
        <p class="text-xs font-bold uppercase tracking-wide text-cyan-300">Department</p>
        <h1 class="mt-2 text-4xl font-black text-white md:text-5xl">{{ $category->name }}</h1>
        @if($category->description)
            <p class="mt-3 max-w-2xl text-gray-300">{{ $category->description }}</p>
        @endif
    </div>
</header>

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
    @if($subcategories->isNotEmpty())
        <div class="scroll-row mb-6">
            <a href="{{ route('products.category', $category->slug) }}" class="cat-pill active">All {{ $category->name }}</a>
            @foreach($subcategories as $sub)
                <a href="{{ route('products.category', $sub->slug) }}" class="cat-pill">{{ $sub->name }}</a>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[280px_1fr]">
        <aside>
            <form method="GET" id="filter-form" class="sticky top-28 rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                <input type="hidden" name="sort" value="{{ request('sort', 'popular') }}">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-bold text-white">Filters</h2>
                    @if(request()->query())
                        <a href="{{ route('products.category', $category->slug) }}" class="text-xs text-red-300 hover:text-red-200">Clear</a>
                    @endif
                </div>

                @if($brands->isNotEmpty())
                    <div class="mb-6">
                        <h3 class="mb-3 text-sm font-semibold text-gray-300">Brand</h3>
                        <div class="space-y-2">
                            @foreach($brands as $brand)
                                <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-400">
                                    <input type="checkbox" name="brand[]" value="{{ $brand->slug }}" {{ in_array($brand->slug, (array) request('brand', []), true) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded text-cyan-400">
                                    {{ $brand->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mb-6">
                    <h3 class="mb-3 text-sm font-semibold text-gray-300">Price</h3>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" class="form-input py-2 text-sm">
                        <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" class="form-input py-2 text-sm">
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="mb-3 text-sm font-semibold text-gray-300">Rating</h3>
                    @foreach([4, 3, 2] as $rating)
                        <label class="mb-2 flex cursor-pointer items-center gap-2 text-sm text-gray-400">
                            <input type="radio" name="rating" value="{{ $rating }}" {{ (string) request('rating') === (string) $rating ? 'checked' : '' }} onchange="this.form.submit()" class="text-cyan-400">
                            {{ $rating }}★ and above
                        </label>
                    @endforeach
                </div>

                <button type="submit" class="btn-primary w-full">Apply Filters</button>
            </form>
        </aside>

        <section>
            <div class="mb-5 flex flex-col gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-400">{{ $products->total() }} products in {{ $category->name }}</p>
                <select form="filter-form" onchange="document.querySelector('#filter-form input[name=sort]').value = this.value; document.getElementById('filter-form').submit()" class="form-input max-w-full py-2 text-sm sm:max-w-56">
                    <option value="popular" {{ request('sort', 'popular') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Top Rated</option>
                </select>
            </div>

            @if($products->isEmpty())
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] py-20 text-center">
                    <h2 class="text-xl font-bold text-white">No products found in this category</h2>
                    <a href="{{ route('products.index') }}" class="btn-primary mt-5">Browse All Products</a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-4 xl:grid-cols-4">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-10 flex justify-center">
                    {{ $products->links('vendor.pagination.custom') }}
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
