@extends('layouts.app')
@section('title', 'Visual Search Results - IMA MARKET')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- ── Header ── --}}
    <div class="flex flex-wrap items-start gap-4 mb-8">
        <a href="{{ route('home') }}"
           class="p-2.5 rounded-xl text-gray-400 hover:text-white transition-colors shrink-0"
           style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.08);">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>

        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                     style="background:linear-gradient(135deg,#00d4ff,#0066ff);">
                    <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white leading-tight">
                        Visual Search Results
                        @if(!empty($category) && $category !== 'Similar Products')
                        &mdash; <span style="color:#00d4ff;">{{ $category }}</span>
                        @endif
                    </h1>
                    <p class="text-gray-400 text-sm mt-0.5">
                        {{ $products->count() }} similar products found
                        @if(!empty($signals['keywords']))
                        &middot; Detected:
                        <span class="text-cyan-400">{{ implode(', ', array_slice($signals['keywords'], 0, 5)) }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <button onclick="openVisualSearch()"
                class="btn-primary shrink-0 text-sm py-2.5 px-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Search Again
        </button>
    </div>

    @if($products->isEmpty())
    {{-- ── Empty state ── --}}
    <div class="text-center py-20">
        <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4"
             style="background:rgba(0,212,255,0.08); border:1px solid rgba(0,212,255,0.2);">
            <svg class="w-10 h-10 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <h2 class="text-xl text-white font-semibold mb-2">No matches found</h2>
        <p class="text-gray-400 mb-6 text-sm">Try uploading a clearer product photo or use a different angle</p>
        <div class="flex gap-3 justify-center flex-wrap">
            <button onclick="openVisualSearch()" class="btn-primary">Try Another Image</button>
            <a href="{{ route('products.index') }}" class="btn-outline">Browse All Products</a>
        </div>
    </div>

    @else
    {{-- ── Results grid ── --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3 md:gap-4">
        @foreach($products as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>

    {{-- ── Bottom CTA ── --}}
    <div class="mt-12 text-center">
        <p class="text-gray-500 text-sm mb-4">Not finding what you're looking for?</p>
        <div class="flex gap-3 justify-center flex-wrap">
            <button onclick="openVisualSearch()" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Search with Another Image
            </button>
            <a href="{{ route('products.index') }}" class="btn-outline">Browse All Products</a>
        </div>
    </div>
    @endif

</div>
@endsection
