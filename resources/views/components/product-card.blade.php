@php
    $price = $product->sale_price ?? $product->price;
    $oldPrice = $product->sale_price ? $product->price : null;
    $rating = (float) $product->rating;
    // Avoid N+1: check wishlist from preloaded relation if available
    $isWishlisted = auth()->check()
        ? (isset($product->wishlists)
            ? $product->wishlists->where('user_id', auth()->id())->isNotEmpty()
            : auth()->user()->wishlists()->where('product_id', $product->id)->exists())
        : false;
@endphp

<article class="product-card group flex h-full flex-col">
    <div class="product-img-container">
        <a href="{{ route('products.show', $product->slug) }}" aria-label="{{ $product->name }}">
            <img
                src="{{ $product->display_image }}"
                alt="{{ $product->name }}"
                class="img-primary"
                loading="lazy"
                decoding="async"
                onerror="this.src='{{ $product->display_hover_image }}'">
            <img
                src="{{ $product->display_hover_image }}"
                alt="{{ $product->name }} alternate view"
                class="img-hover"
                loading="lazy"
                decoding="async"
                onerror="this.style.display='none'">
        </a>

        <div class="absolute left-2 top-2 flex flex-col gap-1">
            @if($product->discount_percent > 0)
                <span class="badge-discount">{{ $product->discount_percent }}% OFF</span>
            @endif
            @if($product->is_new_arrival)
                <span class="badge-new">NEW</span>
            @elseif($product->is_trending)
                <span class="badge-trending">HOT</span>
            @endif
        </div>

        @auth
            <button type="button"
                    onclick="event.preventDefault(); toggleWishlist(this, {{ $product->id }})"
                    class="absolute right-2 top-2 flex h-9 w-9 items-center justify-center rounded-full bg-black/50 text-white opacity-100 ring-1 ring-white/10 backdrop-blur transition hover:scale-105 hover:text-red-400 md:opacity-0 md:group-hover:opacity-100"
                    aria-label="Toggle wishlist">
                <svg class="h-4 w-4"
                     fill="{{ $isWishlisted ? '#ef4444' : 'none' }}"
                     stroke="{{ $isWishlisted ? '#ef4444' : 'currentColor' }}"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button>
        @endauth

        <div class="absolute inset-x-2 bottom-2 grid translate-y-2 grid-cols-2 gap-2 opacity-0 transition group-hover:translate-y-0 group-hover:opacity-100">
            <a href="{{ route('products.show', $product->slug) }}" class="rounded-lg border border-white/15 bg-black/65 px-2 py-2 text-center text-[11px] font-bold uppercase tracking-wide text-white backdrop-blur hover:border-cyan-400 hover:text-cyan-300">
                Quick View
            </a>
            <button type="button" onclick="event.preventDefault(); addToCart({{ $product->id }})" class="rounded-lg bg-cyan-400 px-2 py-2 text-[11px] font-black uppercase tracking-wide text-slate-950 hover:bg-cyan-300">
                Add
            </button>
        </div>
    </div>

    <div class="flex flex-1 flex-col p-3">
        <a href="{{ route('products.show', $product->slug) }}" class="flex flex-1 flex-col">
            <div class="mb-1 flex items-center justify-between gap-2">
                <p class="truncate text-[11px] font-semibold uppercase tracking-wide text-gray-500">{{ $product->brand?->name ?? 'IMA Select' }}</p>
                <div class="flex items-center gap-1 rounded-md bg-emerald-500/10 px-1.5 py-0.5 text-[11px] font-bold text-emerald-300">
                    <span>{{ number_format($rating, 1) }}</span>
                    <span>★</span>
                </div>
            </div>
            <h3 class="line-clamp-2 min-h-[2.5rem] text-sm font-semibold leading-5 text-gray-100">{{ $product->name }}</h3>
            @if($product->category)
            <p class="mt-1 text-[10px] uppercase tracking-wide text-cyan-400/70">{{ $product->category->name }}</p>
            @endif
            <p class="mt-0.5 text-xs text-gray-500">{{ number_format($product->review_count) }} reviews</p>

            <div class="mt-auto pt-3">
                <div class="flex flex-wrap items-end gap-2">
                    <span class="text-base font-black text-cyan-300">₹{{ number_format($price) }}</span>
                    @if($oldPrice)
                        <span class="text-xs text-gray-500 line-through">₹{{ number_format($oldPrice) }}</span>
                    @endif
                </div>
            </div>
        </a>
    </div>
</article>