@extends('layouts.app')
@section('title', 'Order Confirmed - IMA MARKET')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="w-24 h-24 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-6 animate-pulse-glow">
        <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <h1 class="font-display text-3xl font-bold text-white mb-3">Order Confirmed!</h1>
    <p class="text-gray-400 mb-6">Thank you for your order. We'll start processing it right away.</p>

    <div class="glass rounded-xl p-6 mb-8 text-left" style="border: 1px solid rgba(255,255,255,0.06);">
        <div class="flex justify-between mb-3">
            <span class="text-gray-400">Order Number</span>
            <span class="text-cyan-400 font-bold">{{ $order->order_number }}</span>
        </div>
        <div class="flex justify-between mb-3">
            <span class="text-gray-400">Total Amount</span>
            <span class="text-white font-bold">₹{{ number_format($order->total_amount) }}</span>
        </div>
        <div class="flex justify-between mb-3">
            <span class="text-gray-400">Payment Method</span>
            <span class="text-white capitalize">{{ $order->payment_method }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-400">Estimated Delivery</span>
            <span class="text-green-400">{{ $order->estimated_delivery?->format('D, d M Y') }}</span>
        </div>
    </div>

    <div class="flex gap-4 justify-center">
        <a href="{{ route('orders.show', $order->order_number) }}" class="btn-primary">Track Order</a>
        <a href="{{ route('products.index') }}" class="glass px-6 py-3 rounded-lg text-gray-300 hover:text-white transition-all" style="border: 1px solid rgba(255,255,255,0.1);">Continue Shopping</a>
    </div>
</div>
@endsection
