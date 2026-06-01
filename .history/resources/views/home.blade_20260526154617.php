@extends('layouts.app')

@section('title', 'IMA MARKET - Premium Fashion & Lifestyle Marketplace')

@php
    $sections = [
        ['title' => 'Trending Products', 'eyebrow' => 'Hot right now', 'products' => $trendingProducts, 'url' => route('products.index', ['trending' => 1])],
        ['title' => 'Fashion', 'eyebrow' => 'Premium style edit', 'products' => $fashionProducts, 'url' => route('products.index')],
        ['title' => 'Electronics', 'eyebrow' => 'Tech essentials', 'products' => $electronicsProducts, 'url' => route('products.category', 'electronics')],
        ['title' => 'Beauty', 'eyebrow' => 'Glow & care', 'products' => $beautyProducts, 'url' => route('products.category', 'beauty')],
        ['title' => 'Shoes', 'eyebrow' => 'Step in style', 'products' => $shoesProducts, 'url' => route('products.category', 'shoes')],
        ['title' => 'Watches', 'eyebrow' => 'Timeless picks', 'products' => $watchesProducts, 'url' => route('products.category', 'watches')],
        ['title' => 'New Arrivals', 'eyebrow' => 'Fresh drops', 'products' => $newArrivals, 'url' => route('products.index', ['new' => 1])],
    ];
    $heroProduct = $featuredProducts->first() ?? $bestSellers->first();
@endphp

@section('content')
<section class="relative overflow-hidden border-b border-white/10 bg-[#070b14]">
    <div class="absolute inset-0 opacity-30" style="background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.05fr_.95fr] lg:py-16">
        <div class="animate-fade-up">
            <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-cyan-400/25 bg-cyan-400/10 px-4 py-2 text-xs font-bold uppercase tracking-wide text-cyan-200">
                New season edit live
            </div>
            <h1 class="max-w-3xl text-4xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">
                Premium fashion, tech and lifestyle picks in one sharp marketplace.
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-gray-400 sm:text-lg">
                Browse independent seller stalls — fashion, electronics, beauty & more. Amazon meets Myntra meets Meesho.
            </p>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <a href="{{ url('/products') }}" class="btn-primary justify-center">Shop All Products</a>
                <a href="{{ url('/stalls') }}" class="btn-outline justify-center" data-customer-link="stalls">Explore Stalls</a>
                <a href="{{ url('/seller/apply') }}" class="btn-gold justify-center" data-customer-link="seller-register">Open Your Stall</a>
            </div>
            <div class="mt-9 grid max-w-xl grid-cols-3 gap-3">
                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-2xl font-black text-cyan-300">{{ number_format($bestSellers->sum('sold_count')) }}+</p>
                    <p class="mt-1 text-xs text-gray-500">Items sold</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-2xl font-black text-yellow-300">{{ $featuredBrands->count() }}+</p>
                    <p class="mt-1 text-xs text-gray-500">Featured brands</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-2xl font-black text-emerald-300">{{ $categories->count() }}</p>
                    <p class="mt-1 text-xs text-gray-500">Departments</p>
                </div>
            </div>
        </div>

        @if($heroProduct)
            <div class="relative animate-float">
                <a href="{{ route('products.show', $heroProduct->slug) }}" class="block overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03] shadow-2xl shadow-black/40">
                    <div class="grid grid-cols-[1fr_.85fr]">
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="{{ $heroProduct->display_image }}" alt="{{ $heroProduct->name }}" class="h-full w-full object-cover">
                        </div>
                        <div class="flex flex-col justify-between p-5">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wide text-cyan-300">{{ $heroProduct->brand?->name ?? 'IMA Select' }}</p>
                                <h2 class="mt-2 text-xl font-black leading-tight text-white">{{ $heroProduct->name }}</h2>
                                <p class="mt-3 text-sm text-gray-400">{{ Str::limit($heroProduct->short_description ?? $heroProduct->description, 105) }}</p>
                            </div>
                            <div>
                                <div class="mb-4 flex items-end gap-2">
                                    <span class="text-2xl font-black text-cyan-300">₹{{ number_format($heroProduct->sale_price ?? $heroProduct->price) }}</span>
                                    @if($heroProduct->sale_price)
                                        <span class="text-sm text-gray-500 line-through">₹{{ number_format($heroProduct->price) }}</span>
                                    @endif
                                </div>
                                <span class="inline-flex rounded-lg bg-cyan-400 px-4 py-2 text-sm font-black text-slate-950">View Deal</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endif
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
    <div class="scroll-row">
        @foreach($categories as $category)
            <a href="{{ route('products.category', $category->slug) }}" class="min-w-[150px] overflow-hidden rounded-xl border border-white/10 bg-white/[0.03] transition hover:-translate-y-1 hover:border-cyan-400/50">
                <img src="{{ $category->image }}" alt="{{ $category->name }}" class="h-24 w-full object-cover" loading="lazy">
                <div class="p-3">
                    <p class="text-sm font-bold text-white">{{ $category->name }}</p>
                    <p class="text-xs text-gray-500">{{ $category->products_count }} items</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        @foreach($categories->take(3) as $category)
            <a href="{{ route('products.category', $category->slug) }}" class="relative min-h-[190px] overflow-hidden rounded-2xl border border-white/10 bg-slate-900 group">
                <img src="{{ $category->banner_image ?? $category->image }}" alt="{{ $category->name }}" class="absolute inset-0 h-full w-full object-cover opacity-55 transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5">
                    <p class="text-xs font-bold uppercase tracking-wide text-cyan-300">Department</p>
                    <h2 class="mt-1 text-2xl font-black text-white">{{ $category->name }}</h2>
                </div>
            </a>
        @endforeach
    </div>
</section>

@if(isset($featuredStalls) && $featuredStalls->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
    <div class="mb-5 flex items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wide text-amber-300">Digital Mall</p>
            <h2 class="section-title mt-1">Featured Stalls</h2>
        </div>
        <a href="{{ url('/stalls') }}" class="hidden text-sm font-semibold text-amber-300 hover:text-amber-200 sm:block">All stalls →</a>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($featuredStalls as $stall)
            @include('components.stall-card', ['stall' => $stall])
        @endforeach
    </div>
</section>
@endif

@foreach($sections as $section)
    @if($section['products']->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-cyan-300">{{ $section['eyebrow'] }}</p>
                    <h2 class="section-title mt-1">{{ $section['title'] }}</h2>
                </div>
                <a href="{{ $section['url'] }}" class="hidden text-sm font-semibold text-cyan-300 hover:text-cyan-200 sm:block">View all</a>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-4 lg:grid-cols-5 xl:grid-cols-6">
                @foreach($section['products']->unique('display_image')->take(12) as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
@endforeach

@if($featuredBrands->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
        <div class="mb-5 flex items-end justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-cyan-300">Official store edit</p>
                <h2 class="section-title mt-1">Featured Brands</h2>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-6">
            @foreach($featuredBrands as $brand)
                <a href="{{ route('products.index', ['brand' => $brand->slug]) }}" class="flex min-h-24 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-4 text-center transition hover:-translate-y-1 hover:border-cyan-400/50">
                    <div>
                        <p class="text-lg font-black text-white">{{ $brand->name }}</p>
                        @if($brand->description)
                            <p class="mt-1 text-xs text-gray-500">{{ $brand->description }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif

<section class="border-y border-white/10 bg-white/[0.025]">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-4 px-4 py-8 sm:px-6 md:grid-cols-4">
        @foreach([
            ['title' => 'Free Delivery', 'desc' => 'Above ₹499'],
            ['title' => 'Authentic Products', 'desc' => 'Verified sellers'],
            ['title' => 'Easy Returns', 'desc' => '7 day window'],
            ['title' => 'Secure Payments', 'desc' => 'Razorpay + COD'],
        ] as $feature)
            <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                <p class="font-bold text-white">{{ $feature['title'] }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $feature['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection
