@extends('layouts.app')
@section('title', 'Payment Failed - IMA MARKET')
@section('content')
<div class="max-w-lg mx-auto px-4 py-16 text-center">
    <div class="w-24 h-24 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <h1 class="text-3xl font-bold text-white mb-3">Payment Failed</h1>
    <p class="text-gray-400 mb-8">Your payment could not be processed. Your order has been placed but not yet confirmed.</p>
    <div class="flex gap-4 justify-center">
        <a href="{{ route('checkout.razorpay', $order) }}" class="btn-primary">Retry Payment</a>
        <a href="{{ route('orders.show', $order->order_number) }}" class="glass px-6 py-3 rounded-lg text-gray-300" style="border: 1px solid rgba(255,255,255,0.1);">View Order</a>
    </div>
</div>
@endsection
