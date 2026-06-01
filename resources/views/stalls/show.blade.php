@extends('layouts.app')
@section('title', $stall->name . ' - Stall')

@section('content')
<section class="relative border-b border-white/10 overflow-hidden">
    <div class="absolute inset-0">
        @if($stall->banner_url)
        <img src="{{ $stall->banner_url }}" alt="" class="w-full h-full object-cover opacity-40">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#060a12] via-[#060a12]/80 to-transparent"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 py-12 sm:px-6">
        <div class="flex flex-col md:flex-row gap-6 items-start md:items-end">
            <div class="w-24 h-24 rounded-2xl border-2 border-amber-500/30 bg-slate-800 overflow-hidden flex items-center justify-center shrink-0 shadow-xl">
                @if($stall->logo_url)
                <img src="{{ $stall->logo_url }}" alt="" class="w-full h-full object-cover">
                @else
                <span class="text-4xl font-black text-amber-300">{{ strtoupper(substr($stall->name, 0, 1)) }}</span>
                @endif
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-3xl font-black text-white">{{ $stall->name }}</h1>
                    @if($stall->verified)
                    <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/40 bg-emerald-500/15 px-3 py-1 text-xs font-bold text-emerald-300">✓ Verified Stall</span>
                    @endif
                </div>
                <p class="text-amber-300 text-sm font-semibold mt-1">{{ $stall->category }}</p>
                <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-gray-400">
                    <span>★ {{ number_format($stall->rating, 1) }} ({{ $stall->review_count }} reviews)</span>
                    <span>{{ number_format($stall->follower_count) }} followers</span>
                    <span>{{ $products->total() }} products</span>
                </div>
                <p class="text-gray-400 mt-3 max-w-2xl">{{ $stall->description }}</p>
            </div>
            <div class="flex flex-col gap-2 shrink-0">
                @auth
                <form action="{{ route('stalls.follow', $stall->slug) }}" method="POST">
                    @csrf
                    <button type="submit" class="{{ $isFollowing ? 'btn-outline' : 'btn-gold' }} w-full py-2.5 text-sm">
                        {{ $isFollowing ? 'Following' : 'Follow Stall' }}
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="btn-gold text-center py-2.5 text-sm">Login to Follow</a>
                @endauth
                <form method="GET">
                    <select name="sort" onchange="this.form.submit()" class="form-input text-sm w-full">
                        <option value="">Popular</option>
                        <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                        <option value="rating" @selected(request('sort') === 'rating')>Top Rated</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High</option>
                    </select>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-10 sm:px-6">
    <h2 class="section-title mb-6">Products</h2>
    @if($products->isNotEmpty())
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-4 lg:grid-cols-5 xl:grid-cols-6">
        @foreach($products as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
    <div class="mt-10">{{ $products->links() }}</div>
    @else
    <p class="text-gray-500 text-center py-16">This seller has not listed products yet.</p>
    @endif
</section>

@if($reviews->isNotEmpty() || auth()->check())
<section class="max-w-7xl mx-auto px-4 pb-16 sm:px-6">
    <h2 class="section-title mb-6">Stall Reviews</h2>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @auth
        <form action="{{ route('stalls.reviews.store', $stall->slug) }}" method="POST" class="glass rounded-xl p-5 lg:col-span-1" style="border:1px solid rgba(255,255,255,0.08);">
            @csrf
            <label class="text-gray-400 text-sm">Your rating</label>
            <select name="rating" class="form-input mt-1 mb-3" required>
                @for($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}">{{ $i }} stars</option>
                @endfor
            </select>
            <textarea name="comment" rows="3" class="form-input mb-3" placeholder="Share your experience with this stall..."></textarea>
            <button type="submit" class="btn-primary w-full py-2 text-sm">Submit Review</button>
        </form>
        @endauth
        <div class="{{ auth()->check() ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-3">
            @forelse($reviews as $review)
            <div class="glass rounded-xl p-4" style="border:1px solid rgba(255,255,255,0.06);">
                <div class="flex justify-between">
                    <p class="text-white font-medium text-sm">{{ $review->user->name }}</p>
                    <span class="text-amber-300 text-sm">★ {{ $review->rating }}</span>
                </div>
                @if($review->comment)<p class="text-gray-400 text-sm mt-2">{{ $review->comment }}</p>@endif
            </div>
            @empty
            <p class="text-gray-500 text-sm">No reviews yet. Be the first!</p>
            @endforelse
        </div>
    </div>
</section>
@endif
@endsection
