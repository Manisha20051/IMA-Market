@extends('layouts.app')

@section('title', 'Shopping Cart - IMA MARKET')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-white mb-6">Shopping Cart
        @if($cartItems->isNotEmpty())
        <span class="text-gray-400 text-lg font-normal">({{ $cartItems->sum('quantity') }} items)</span>
        @endif
    </h1>

    @if($cartItems->isEmpty() && $savedItems->isEmpty())
    <div class="text-center py-20">
        <svg class="w-24 h-24 text-gray-600 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        <h2 class="text-2xl text-gray-400 mb-3">Your cart is empty</h2>
        <p class="text-gray-500 mb-6">Add products to your cart to continue shopping</p>
        <a href="{{ route('products.index') }}" class="btn-primary">Start Shopping</a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($cartItems as $item)
            @if($item->product)
            <div class="glass rounded-xl p-4 flex gap-4" style="border: 1px solid rgba(255,255,255,0.06);">
                <a href="{{ route('products.show', $item->product->slug) }}" class="w-24 h-28 rounded-lg overflow-hidden bg-gray-800 shrink-0">
                    <img src="{{ $item->product->display_image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover" loading="lazy">
                </a>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between">
                        <div class="min-w-0">
                            @if($item->product->brand)
                            <p class="text-gray-500 text-xs">{{ $item->product->brand->name }}</p>
                            @endif
                            <h3 class="text-white font-medium truncate">{{ $item->product->name }}</h3>
                            @if($item->size || $item->color)
                            <p class="text-gray-400 text-xs mt-1">
                                @if($item->size) Size: <span class="text-white">{{ $item->size }}</span> @endif
                                @if($item->size && $item->color) | @endif
                                @if($item->color) Color: <span class="text-white">{{ $item->color }}</span> @endif
                            </p>
                            @endif
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-cyan-400 font-bold">₹{{ number_format(($item->product->sale_price ?? $item->product->price) * $item->quantity) }}</p>
                            @if($item->product->sale_price)
                            <p class="text-gray-500 text-xs line-through">₹{{ number_format($item->product->price * $item->quantity) }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-3">
                        <!-- Quantity -->
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <div class="flex items-center glass rounded-lg overflow-hidden" style="border: 1px solid rgba(255,255,255,0.1);">
                                <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                        class="px-3 py-1 text-gray-300 hover:text-white text-sm">−</button>
                                <span class="px-3 text-white text-sm font-medium">{{ $item->quantity }}</span>
                                <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                        class="px-3 py-1 text-gray-300 hover:text-white text-sm">+</button>
                            </div>
                        </form>

                        <div class="flex items-center gap-3">
                            <form action="{{ route('cart.save-for-later', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs text-gray-400 hover:text-cyan-400 transition-colors">Save for Later</button>
                            </form>
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition-colors">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endforeach

            <!-- Saved for Later -->
            @if($savedItems->isNotEmpty())
            <div class="mt-6">
                <h2 class="text-lg font-semibold text-gray-300 mb-4">Saved for Later ({{ $savedItems->count() }})</h2>
                @foreach($savedItems as $item)
                @if($item->product)
                <div class="glass rounded-xl p-4 flex gap-4 mb-3" style="border: 1px solid rgba(255,255,255,0.06); opacity: 0.7;">
                    <img src="{{ $item->product->display_image }}" alt="{{ $item->product->name }}" class="w-20 h-24 rounded-lg object-cover bg-gray-800" loading="lazy">
                    <div class="flex-1">
                        <h3 class="text-white text-sm font-medium">{{ $item->product->name }}</h3>
                        <p class="text-cyan-400 font-bold mt-1">₹{{ number_format($item->product->sale_price ?? $item->product->price) }}</p>
                        <div class="flex gap-3 mt-2">
                            <form action="{{ route('cart.move-to-cart', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs text-cyan-400 hover:text-cyan-300">Move to Cart</button>
                            </form>
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-400">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
            @endif
        </div>

        <!-- Order Summary -->
        <div>
            <div class="glass rounded-xl p-6 sticky top-24" style="border: 1px solid rgba(255,255,255,0.06);">
                <h2 class="text-white font-bold text-lg mb-6">Order Summary</h2>

                <!-- Coupon -->
                @if(!session('coupon_code'))
                <form action="{{ route('cart.coupon.apply') }}" method="POST" class="mb-5">
                    @csrf
                    <div class="flex gap-2">
                        <input type="text" name="coupon_code" placeholder="Coupon code"
                               class="form-input flex-1 py-2 text-sm">
                        <button type="submit" class="btn-primary py-2 px-4 text-sm whitespace-nowrap">Apply</button>
                    </div>
                </form>
                @else
                <div class="mb-5 p-3 rounded-lg bg-green-500/10 border border-green-500/30 flex items-center justify-between">
                    <div>
                        <p class="text-green-400 text-sm font-medium">{{ session('coupon_code') }} applied</p>
                        <p class="text-green-300 text-xs">-₹{{ number_format(session('discount', 0)) }} saved</p>
                    </div>
                    <form action="{{ route('cart.coupon.remove') }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-400 text-xs">✕</button>
                    </form>
                </div>
                @endif

                <!-- Summary lines -->
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Subtotal</span>
                        <span class="text-white">₹{{ number_format($subtotal) }}</span>
                    </div>
                    @if($discount > 0)
                    <div class="flex justify-between text-green-400">
                        <span>Discount</span>
                        <span>-₹{{ number_format($discount) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-400">Shipping</span>
                        <span class="{{ $shipping === 0 ? 'text-green-400' : 'text-white' }}">
                            {{ $shipping === 0 ? 'FREE' : '₹' . $shipping }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">GST (18%)</span>
                        <span class="text-white">₹{{ number_format($tax) }}</span>
                    </div>
                    <div class="gradient-line"></div>
                    <div class="flex justify-between text-lg font-bold">
                        <span class="text-white">Total</span>
                        <span class="text-cyan-400">₹{{ number_format($total) }}</span>
                    </div>
                </div>

                @if($shipping > 0)
                <p class="text-gray-500 text-xs mt-2">Add ₹{{ 499 - $subtotal }} more for free shipping</p>
                @endif

                <a href="{{ route('checkout.index') }}" class="btn-gold w-full mt-6 block text-center py-3 text-base">
                    Proceed to Checkout →
                </a>

                <a href="{{ route('products.index') }}" class="block text-center text-gray-400 hover:text-white text-sm mt-3 transition-colors">
                    ← Continue Shopping
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
