@extends('layouts.app')
@section('title', 'Wishlist - IMA MARKET')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-white mb-6">My Wishlist
        @if($items->isNotEmpty())
        <span class="text-gray-400 text-lg font-normal">({{ $items->count() }} items)</span>
        @endif
    </h1>

    @if($items->isEmpty())
    <div class="text-center py-20">
        <svg class="w-20 h-20 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <h2 class="text-xl text-gray-400 mb-4">Your wishlist is empty</h2>
        <a href="{{ route('products.index') }}" class="btn-primary">Discover Products</a>
    </div>
    @else
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($items as $item)
        @if($item->product)
        <div class="product-card group relative">
            <div class="product-img-container">
                <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover"
                     onerror="this.src='https://images.pexels.com/photos/934063/pexels-photo-934063.jpeg?auto=compress&w=400'">
                @if($item->product->discount_percent > 0)
                <span class="absolute top-2 left-2 badge-discount">-{{ $item->product->discount_percent }}%</span>
                @endif
                <form action="{{ route('wishlist.remove', $item) }}" method="POST" class="absolute top-2 right-2">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-8 h-8 glass rounded-full flex items-center justify-center text-red-400 hover:bg-red-500/20" style="border: 1px solid rgba(239,68,68,0.3);">
                        <svg class="w-4 h-4" fill="#ef4444" stroke="#ef4444" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </form>
            </div>
            <a href="{{ route('products.show', $item->product->slug) }}" class="block p-3">
                <p class="text-xs text-gray-500">{{ $item->product->brand?->name }}</p>
                <h3 class="text-sm text-gray-200 font-medium truncate">{{ $item->product->name }}</h3>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-cyan-400 font-bold text-sm">₹{{ number_format($item->product->sale_price ?? $item->product->price) }}</span>
                    @if($item->product->sale_price)
                    <span class="text-gray-500 text-xs line-through">₹{{ number_format($item->product->price) }}</span>
                    @endif
                </div>
            </a>
            <div class="px-3 pb-3">
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-primary w-full py-2 text-xs">Add to Cart</button>
                </form>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @endif
</div>
@endsection
