@extends('layouts.app')

@section('title', $product->name . ' - IMA MARKET')
@section('description', $product->short_description ?? Str::limit($product->description, 160))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-cyan-400">Home</a>
        <span>/</span>
        <a href="{{ route('products.category', $product->category->slug) }}" class="hover:text-cyan-400">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-gray-300 truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <!-- Image Gallery -->
        <div class="sticky top-24">
            <div class="flex gap-4">
                <!-- Thumbnails -->
                @if(count($product->gallery_images) > 1)
                <div class="flex flex-col gap-2 w-16">
                    @foreach($product->gallery_images as $idx => $img)
                    <button onclick="switchImage('{{ $img }}', this)"
                            class="thumbnail-btn w-16 h-16 rounded-lg overflow-hidden border-2 transition-all {{ $idx === 0 ? 'border-cyan-500' : 'border-transparent hover:border-gray-500' }}">
                        <img src="{{ $img }}" alt="View {{ $idx+1 }}" class="w-full h-full object-cover" loading="lazy">
                    </button>
                    @endforeach
                </div>
                @endif

                <!-- Main Image -->
                <div class="flex-1">
                    <div class="relative overflow-hidden rounded-2xl bg-gray-900 aspect-square" id="main-image-container">
                        <img id="main-image" src="{{ $product->display_image }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover transition-all duration-300 cursor-zoom-in hover:scale-110"
                             onclick="openZoom(this.src)"
                             onerror="this.src='{{ $product->display_hover_image }}'">
                        @if($product->discount_percent > 0)
                        <div class="absolute top-4 left-4">
                            <span class="badge-discount text-sm py-1 px-3">-{{ $product->discount_percent }}% OFF</span>
                        </div>
                        @endif
                        @if($product->is_new_arrival)
                        <div class="absolute top-4 right-4">
                            <span class="badge-new text-sm py-1 px-3">NEW</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <div class="flex flex-wrap items-center gap-3">
                @if($product->brand)
                <a href="{{ route('products.index') }}?brand={{ $product->brand->slug }}" class="text-cyan-400 text-sm hover:underline">{{ $product->brand->name }}</a>
                @endif
                @if($product->stall)
                <a href="{{ route('stalls.show', $product->stall->slug) }}" class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-200 hover:border-amber-400/50">
                    🏪 {{ $product->stall->name }}
                    @if($product->stall->verified)<span class="text-emerald-400">✓</span>@endif
                </a>
                @endif
            </div>

            <h1 class="text-2xl md:text-3xl font-bold text-white mt-2 mb-3 leading-tight">{{ $product->name }}</h1>

            <!-- Rating Summary -->
            <div class="flex items-center gap-3 mb-4">
                <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $product->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                    <span class="text-white font-semibold ml-1">{{ number_format($product->rating, 1) }}</span>
                </div>
                <span class="text-gray-500">|</span>
                <span class="text-gray-400 text-sm">{{ $product->review_count }} Reviews</span>
                <span class="text-gray-500">|</span>
                <span class="text-green-400 text-sm">{{ $product->sold_count }}+ Sold</span>
            </div>

            <!-- Price -->
            <div class="glass rounded-xl p-4 mb-6" style="border: 1px solid rgba(255,255,255,0.08);">
                <div class="flex items-end gap-3">
                    <span class="text-4xl font-bold" style="color: #00d4ff;">
                        ₹{{ number_format($product->sale_price ?? $product->price) }}
                    </span>
                    @if($product->sale_price)
                    <span class="text-gray-400 text-xl line-through">₹{{ number_format($product->price) }}</span>
                    <span class="badge-discount text-sm py-1 px-3">{{ $product->discount_percent }}% OFF</span>
                    @endif
                </div>
                @if($product->sale_price)
                <p class="text-green-400 text-sm mt-1">You save ₹{{ number_format($product->price - $product->sale_price) }}</p>
                @endif
                <p class="text-gray-500 text-xs mt-1">
                    Inclusive of GST @if($product->gst_percentage)({{ $product->gst_percentage }}%)@endif
                </p>
            </div>

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Sizes -->
                @if($product->sizes && count($product->sizes) > 0)
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-gray-300 font-medium text-sm">Size</h3>
                        <a href="#" class="text-cyan-400 text-xs hover:underline">Size Guide</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->sizes as $size)
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="{{ $size }}" class="sr-only" required>
                            <span class="size-btn block px-4 py-2 rounded-lg border text-sm font-medium transition-all hover:border-cyan-500"
                                  style="border-color: rgba(255,255,255,0.2); color: #94a3b8;">
                                {{ $size }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Colors -->
                @if($product->colors && count($product->colors) > 0)
                <div class="mb-5">
                    <h3 class="text-gray-300 font-medium text-sm mb-2">Color</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->colors as $color)
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="{{ $color }}" class="sr-only">
                            <span class="color-btn block px-4 py-2 rounded-lg border text-sm transition-all hover:border-cyan-500"
                                  style="border-color: rgba(255,255,255,0.2); color: #94a3b8;">
                                {{ $color }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Quantity -->
                <div class="mb-6">
                    <h3 class="text-gray-300 font-medium text-sm mb-2">Quantity</h3>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center glass rounded-lg overflow-hidden" style="border: 1px solid rgba(255,255,255,0.1);">
                            <button type="button" onclick="changeQty(-1)" class="px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors">−</button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock_quantity }}"
                                   class="w-14 text-center bg-transparent text-white py-3 border-none outline-none">
                            <button type="button" onclick="changeQty(1)" class="px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors">+</button>
                        </div>
                        <span class="text-gray-500 text-sm">{{ $product->stock_quantity }} available</span>
                    </div>
                </div>

                <!-- Stock status -->
                @if($product->stock_quantity > 0)
                    @if($product->stock_quantity <= 5)
                    <p class="text-red-400 text-sm mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></span>
                        Only {{ $product->stock_quantity }} left in stock!
                    </p>
                    @else
                    <p class="text-green-400 text-sm mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                        In Stock
                    </p>
                    @endif
                @else
                <p class="text-red-400 text-sm mb-4">Out of Stock</p>
                @endif

                <div class="flex gap-3 items-stretch">
                    @if($product->stock_quantity > 0)
                    <button type="submit" class="btn-primary flex-1 py-3 text-base">
                        Add to Cart
                    </button>
                    @else
                    <button type="button" disabled class="flex-1 py-3 bg-gray-800 text-gray-500 rounded-lg cursor-not-allowed">
                        Out of Stock
                    </button>
                    @endif

                    @auth
                    <button type="button" onclick="toggleWishlist(this, {{ $product->id }})"
                            class="glass px-4 py-3 rounded-lg hover:border-red-500/50 transition-all" style="border: 1px solid rgba(255,255,255,0.1);">
                        <svg class="w-6 h-6" fill="{{ auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? '#ef4444' : 'none' }}"
                             stroke="{{ auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? '#ef4444' : 'currentColor' }}"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                    @endauth
                </div>
            </form>

            @auth
            @if($product->stock_quantity > 0)
            <form action="{{ route('checkout.buy-now') }}" method="POST" class="mt-3" id="buy-now-form" onsubmit="return syncBuyNowFields()">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" id="buy-now-qty" value="1">
                <input type="hidden" name="size" id="buy-now-size" value="">
                <input type="hidden" name="color" id="buy-now-color" value="">
                <button type="submit" class="btn-gold w-full py-3 text-base">
                    Buy Now — Go to Checkout
                </button>
            </form>
            @endif
            @else
            <a href="{{ route('login') }}" class="btn-gold w-full py-3 text-base text-center block mt-3">Login to Buy Now</a>
            @endauth

            <!-- Delivery Info -->
            <div class="mt-6 glass rounded-xl p-4 space-y-3" style="border: 1px solid rgba(255,255,255,0.06);">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                    <div>
                        <p class="text-sm text-white font-medium">Free delivery</p>
                        <p class="text-xs text-gray-400">On orders above ₹499</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <div>
                        <p class="text-sm text-white font-medium">7 Day Returns</p>
                        <p class="text-xs text-gray-400">Easy hassle-free returns</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-yellow-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm text-white font-medium">100% Authentic</p>
                        <p class="text-xs text-gray-400">Original products only</p>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            @if($product->material || $product->specifications)
            <div class="mt-6">
                <h3 class="text-white font-semibold mb-3">Product Details</h3>
                <div class="space-y-2 text-sm">
                    @if($product->material)
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-24">Material</span>
                        <span class="text-gray-300">{{ $product->material }}</span>
                    </div>
                    @endif
                    @if($product->weight)
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-24">Weight</span>
                        <span class="text-gray-300">{{ $product->weight }}</span>
                    </div>
                    @endif
                    @if($product->tags)
                    <div class="flex gap-2 flex-wrap mt-2">
                        @foreach($product->tags as $tag)
                        <span class="glass px-2 py-1 rounded text-xs text-gray-400" style="border: 1px solid rgba(255,255,255,0.1);">{{ $tag }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Product Description -->
    <div class="mb-12 glass rounded-2xl p-8" style="border: 1px solid rgba(255,255,255,0.06);">
        <h2 class="text-xl font-bold text-white mb-4">Product Description</h2>
        <div class="prose prose-invert max-w-none text-gray-400 leading-relaxed">
            {!! nl2br(e($product->description)) !!}
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-white">Customer Reviews</h2>
            <div class="flex items-center gap-2">
                @for($i = 1; $i <= 5; $i++)
                <svg class="w-5 h-5 {{ $i <= $product->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                @endfor
                <span class="text-white font-bold text-xl">{{ number_format($product->rating, 1) }}</span>
                <span class="text-gray-500">({{ $product->review_count }} reviews)</span>
            </div>
        </div>

        <!-- Review List -->
        <div class="space-y-4 mb-8">
            @forelse($product->reviews()->where('is_approved', true)->latest()->limit(5)->get() as $review)
            <div class="glass rounded-xl p-5" style="border: 1px solid rgba(255,255,255,0.06);">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center text-sm font-bold text-white">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">{{ $review->user->name }}</p>
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                @endfor
                                @if($review->verified_purchase)
                                <span class="text-green-400 text-xs ml-1">✓ Verified</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="text-gray-500 text-xs">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                @if($review->title)
                <h4 class="text-white text-sm font-medium mb-1">{{ $review->title }}</h4>
                @endif
                <p class="text-gray-400 text-sm leading-relaxed">{{ $review->body }}</p>
            </div>
            @empty
            <p class="text-gray-500 text-center py-8">No reviews yet. Be the first to review!</p>
            @endforelse
        </div>

        <!-- Write Review -->
        @auth
        <div class="glass rounded-xl p-6" style="border: 1px solid rgba(255,255,255,0.06);">
            <h3 class="text-white font-semibold mb-4">Write a Review</h3>
            <form action="{{ route('products.reviews.store', $product) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="text-gray-300 text-sm mb-2 block">Rating</label>
                    <div class="flex gap-2">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" class="sr-only" required>
                            <svg class="w-8 h-8 text-gray-500 hover:text-yellow-400 transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </label>
                        @endfor
                    </div>
                </div>
                <div class="mb-4">
                    <input type="text" name="title" placeholder="Review title" class="form-input">
                </div>
                <div class="mb-4">
                    <textarea name="body" rows="4" placeholder="Share your experience..." class="form-input resize-none" required minlength="10"></textarea>
                </div>
                <button type="submit" class="btn-primary">Submit Review</button>
            </form>
        </div>
        @else
        <div class="text-center py-6">
            <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">Login to write a review</a>
        </div>
        @endauth
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
    <div class="mb-12">
        <h2 class="text-xl font-bold text-white mb-6">Related Products</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($relatedProducts as $relProduct)
                @include('components.product-card', ['product' => $relProduct])
            @endforeach
        </div>
    </div>
    @endif

    <!-- Recently Viewed -->
    @if($recentlyViewed->isNotEmpty())
    <div>
        <h2 class="text-xl font-bold text-white mb-6">Recently Viewed</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($recentlyViewed as $viewed)
                @include('components.product-card', ['product' => $viewed])
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Image Zoom Modal -->
<div id="zoom-modal" class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center hidden" onclick="closeZoom()">
    <img id="zoom-image" src="" alt="" class="max-w-[90vw] max-h-[90vh] object-contain rounded-xl">
    <button class="absolute top-4 right-4 text-white glass p-2 rounded-full" onclick="closeZoom()">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>

<script>
function switchImage(src, btn) {
    document.getElementById('main-image').src = src;
    document.querySelectorAll('.thumbnail-btn').forEach(b => b.classList.remove('border-cyan-500'));
    if (btn) {
        btn.classList.add('border-cyan-500');
        btn.classList.remove('border-transparent');
    }
}

function changeQty(delta) {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    const newVal = Math.min(Math.max(1, parseInt(input.value) + delta), max);
    input.value = newVal;
    const buyQty = document.getElementById('buy-now-qty');
    if (buyQty) buyQty.value = newVal;
}

function syncBuyNowFields() {
    const qty = document.getElementById('quantity');
    const buyQty = document.getElementById('buy-now-qty');
    if (qty && buyQty) buyQty.value = qty.value;
    const size = document.querySelector('#add-to-cart-form input[name="size"]:checked');
    const color = document.querySelector('#add-to-cart-form input[name="color"]:checked');
    const buySize = document.getElementById('buy-now-size');
    const buyColor = document.getElementById('buy-now-color');
    if (buySize) buySize.value = size ? size.value : '';
    if (buyColor) buyColor.value = color ? color.value : '';
    if (document.querySelector('#add-to-cart-form input[name="size"]') && !size) {
        alert('Please select a size');
        return false;
    }
    if (document.querySelector('#add-to-cart-form input[name="color"]') && !color) {
        alert('Please select a color');
        return false;
    }
    return true;
}

function openZoom(src) {
    document.getElementById('zoom-image').src = src;
    document.getElementById('zoom-modal').classList.remove('hidden');
}

function closeZoom() {
    document.getElementById('zoom-modal').classList.add('hidden');
}

// Size/color selector styles
document.querySelectorAll('.size-btn').forEach(btn => {
    btn.closest('label').querySelector('input').addEventListener('change', function() {
        document.querySelectorAll('.size-btn').forEach(b => {
            b.style.borderColor = 'rgba(255,255,255,0.2)';
            b.style.color = '#94a3b8';
        });
        if (this.checked) {
            btn.style.borderColor = '#00d4ff';
            btn.style.color = '#00d4ff';
        }
    });
});

document.querySelectorAll('.color-btn').forEach(btn => {
    btn.closest('label').querySelector('input').addEventListener('change', function() {
        document.querySelectorAll('.color-btn').forEach(b => {
            b.style.borderColor = 'rgba(255,255,255,0.2)';
            b.style.color = '#94a3b8';
        });
        if (this.checked) {
            btn.style.borderColor = '#00d4ff';
            btn.style.color = '#00d4ff';
        }
    });
});
</script>
@endsection
