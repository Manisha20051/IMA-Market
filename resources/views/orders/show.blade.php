@extends('layouts.app')
@section('title', 'Order ' . $order->order_number . ' - IMA MARKET')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Order Details</h1>
            <p class="text-gray-400 text-sm">{{ $order->order_number }} • {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('orders.invoice', $order->order_number) }}" class="glass px-4 py-2 rounded-lg text-sm text-gray-300 hover:text-white transition-all" style="border: 1px solid rgba(255,255,255,0.1);">
                Download Invoice
            </a>
            @if($order->canCancel())
            <form action="{{ route('orders.cancel', $order->order_number) }}" method="POST">
                @csrf
                <button type="submit" class="glass px-4 py-2 rounded-lg text-sm text-red-400 hover:bg-red-500/10 transition-all" style="border: 1px solid rgba(239,68,68,0.2);" onclick="return confirm('Cancel this order?')">
                    Cancel Order
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Order Tracking -->
    @if(!in_array($order->status, ['cancelled', 'refunded']))
    <div class="glass rounded-2xl p-6 mb-6" style="border: 1px solid rgba(255,255,255,0.06);">
        <h2 class="text-white font-bold mb-6">Order Tracking</h2>

        <!-- Tracking ID -->
        @if($order->tracking_id)
        <div class="mb-6 p-3 rounded-xl bg-cyan-500/10 border border-cyan-500/20">
            <p class="text-gray-400 text-xs">Tracking ID</p>
            <p class="text-cyan-400 font-mono font-bold">{{ $order->tracking_id }}</p>
        </div>
        @endif

        <!-- Timeline -->
        <div class="relative">
            @foreach($order->tracking_steps as $key => $step)
            @if($key !== 'cancelled')
            <div class="flex items-start gap-4 mb-6 last:mb-0">
                <div class="relative flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center z-10
                        {{ $step['completed'] ? 'bg-gradient-to-br from-cyan-500 to-blue-600' : ($step['current'] ? 'bg-cyan-500/30 border-2 border-cyan-500' : 'bg-gray-800 border-2 border-gray-700') }}">
                        @if($step['completed'] && !$step['current'])
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @elseif($step['current'])
                        <span class="w-3 h-3 bg-cyan-400 rounded-full animate-pulse"></span>
                        @else
                        <span class="w-3 h-3 bg-gray-600 rounded-full"></span>
                        @endif
                    </div>
                    @if(!$loop->last)
                    <div class="w-0.5 h-12 {{ $step['completed'] ? 'bg-gradient-to-b from-cyan-500 to-blue-600' : 'bg-gray-700' }}"></div>
                    @endif
                </div>
                <div class="pt-2">
                    <p class="font-medium {{ $step['current'] ? 'text-cyan-400' : ($step['completed'] ? 'text-white' : 'text-gray-500') }}">
                        {{ $step['label'] }}
                    </p>
                    @if($step['time'])
                    <p class="text-xs text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($step['time'])->format('d M Y, h:i A') }}</p>
                    @elseif($step['current'])
                    <p class="text-xs text-cyan-400 mt-0.5">In Progress...</p>
                    @endif
                </div>
            </div>
            @endif
            @endforeach
        </div>

        @if($order->estimated_delivery)
        <div class="mt-4 p-3 rounded-xl bg-green-500/10 border border-green-500/20">
            <p class="text-gray-400 text-xs">Estimated Delivery</p>
            <p class="text-green-400 font-semibold">{{ $order->estimated_delivery->format('D, d M Y') }}</p>
        </div>
        @endif
    </div>
    @else
    <div class="glass rounded-2xl p-6 mb-6 bg-red-500/10 border border-red-500/20 shadow-[0_0_25px_rgba(239,68,68,0.1)]">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div>
                <h3 class="text-red-400 font-bold text-lg">Order {{ $order->status_label }}</h3>
                @if($order->cancelled_at)
                <p class="text-gray-400 text-sm mt-1">Cancelled on {{ $order->cancelled_at->format('d M Y, h:i A') }}</p>
                @endif
                
                @php 
                    $reason = null;
                    if (!empty($order->tracking_updates)) {
                        $lastUpdate = end($order->tracking_updates);
                        if (str_contains($lastUpdate['message'] ?? '', 'Reason:')) {
                            $reason = $lastUpdate['message'];
                        }
                    }
                    if (!$reason && $order->items->where('seller_status', 'rejected')->first()) {
                        $reason = "Reason: " . $order->items->where('seller_status', 'rejected')->first()->seller_rejection_reason;
                    }
                @endphp
                
                @if($reason)
                <div class="mt-4 p-3 rounded-xl bg-slate-900/50 border border-red-500/10">
                    <p class="text-gray-300 text-sm"><span class="font-semibold text-red-300">Cancellation Details:</span> {{ str_replace('Order cancelled by seller. ', '', $reason) }}</p>
                </div>
                @endif
                
                @if(in_array($order->payment_method, ['razorpay', 'stripe', 'online']) && $order->payment_status === 'paid')
                <div class="mt-4 flex items-center gap-2 text-sm text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Refund Processing. It may take 3-5 business days to reflect in your account.
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Shipping Address -->
        <div class="glass rounded-xl p-5" style="border: 1px solid rgba(255,255,255,0.06);">
            <h3 class="text-white font-semibold mb-3">Delivery Address</h3>
            @php $addr = $order->shipping_address; @endphp
            <p class="text-gray-300 font-medium">{{ $addr['name'] ?? '' }}</p>
            <p class="text-gray-400 text-sm">{{ $addr['phone'] ?? '' }}</p>
            <p class="text-gray-400 text-sm mt-1">
                {{ $addr['address_line1'] ?? '' }}
                @if(!empty($addr['address_line2'])), {{ $addr['address_line2'] }}@endif<br>
                {{ $addr['city'] ?? '' }}, {{ $addr['state'] ?? '' }} - {{ $addr['pincode'] ?? '' }}<br>
                {{ $addr['country'] ?? 'India' }}
            </p>
        </div>

        <!-- Payment Info -->
        <div class="glass rounded-xl p-5" style="border: 1px solid rgba(255,255,255,0.06);">
            <h3 class="text-white font-semibold mb-3">Payment Details</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-400">Method</span>
                    <span class="text-white capitalize">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Status</span>
                    <span class="{{ $order->payment_status === 'paid' ? 'text-green-400' : 'text-yellow-400' }} capitalize">{{ $order->payment_status }}</span>
                </div>
                @if($order->razorpay_payment_id)
                <div class="flex justify-between">
                    <span class="text-gray-400">Payment ID</span>
                    <span class="text-white text-xs font-mono">{{ $order->razorpay_payment_id }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="glass rounded-xl overflow-hidden mb-6" style="border: 1px solid rgba(255,255,255,0.06);">
        <div class="p-4 border-b" style="border-color: rgba(255,255,255,0.06);">
            <h3 class="text-white font-semibold">Order Items ({{ $order->items->count() }})</h3>
        </div>
        <div class="divide-y" style="border-color: rgba(255,255,255,0.06);">
            @foreach($order->items as $item)
            <div class="p-4 flex gap-4">
                <a href="{{ $item->product ? route('products.show', $item->product->slug) : '#' }}">
                    <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}"
                         class="w-20 h-24 rounded-xl object-cover bg-gray-800"
                         onerror="this.src='https://images.pexels.com/photos/934063/pexels-photo-934063.jpeg?auto=compress&w=200'">
                </a>
                <div class="flex-1">
                    <p class="text-gray-400 text-xs">{{ $item->brand_name }}</p>
                    <h4 class="text-white font-medium">{{ $item->product_name }}</h4>
                    @if($item->size || $item->color)
                    <p class="text-gray-400 text-xs mt-1">
                        @if($item->size) Size: {{ $item->size }} @endif
                        @if($item->color) | Color: {{ $item->color }} @endif
                    </p>
                    @endif
                    <p class="text-gray-400 text-xs mt-1">Qty: {{ $item->quantity }}</p>
                </div>
                <div class="text-right">
                    <p class="text-cyan-400 font-bold">₹{{ number_format($item->total) }}</p>
                    @if($item->sale_price && $item->sale_price < $item->price)
                    <p class="text-gray-500 text-xs line-through">₹{{ number_format($item->price * $item->quantity) }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Price Summary -->
    <div class="glass rounded-xl p-5" style="border: 1px solid rgba(255,255,255,0.06);">
        <h3 class="text-white font-semibold mb-4">Price Summary</h3>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-gray-400">Subtotal</span><span class="text-white">₹{{ number_format($order->subtotal) }}</span></div>
            @if($order->discount_amount > 0)
            <div class="flex justify-between text-green-400"><span>Discount</span><span>-₹{{ number_format($order->discount_amount) }}</span></div>
            @endif
            <div class="flex justify-between"><span class="text-gray-400">Shipping</span><span class="{{ $order->shipping_amount == 0 ? 'text-green-400' : 'text-white' }}">{{ $order->shipping_amount == 0 ? 'FREE' : '₹' . number_format($order->shipping_amount) }}</span></div>
            <div class="flex justify-between"><span class="text-gray-400">Tax</span><span class="text-white">₹{{ number_format($order->tax_amount) }}</span></div>
            <div class="gradient-line my-2"></div>
            <div class="flex justify-between text-lg font-bold"><span class="text-white">Total</span><span class="text-cyan-400">₹{{ number_format($order->total_amount) }}</span></div>
        </div>
    </div>
</div>
@endsection
