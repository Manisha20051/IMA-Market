@extends('layouts.app')
@section('title', 'My Orders - IMA MARKET')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-white mb-6">My Orders</h1>

    @if($orders->isEmpty())
    <div class="text-center py-16">
        <svg class="w-20 h-20 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <h2 class="text-xl text-gray-400 mb-4">No orders yet</h2>
        <a href="{{ route('products.index') }}" class="btn-primary">Start Shopping</a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="glass rounded-xl overflow-hidden" style="border: 1px solid rgba(255,255,255,0.06);">
            <div class="p-4 flex items-center justify-between border-b" style="border-color: rgba(255,255,255,0.06);">
                <div class="flex items-center gap-4">
                    <div>
                        <p class="text-white font-medium">{{ $order->order_number }}</p>
                        <p class="text-gray-400 text-xs">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                        @if($order->status === 'delivered') bg-green-500/20 text-green-400
                        @elseif($order->status === 'cancelled') bg-red-500/20 text-red-400
                        @elseif($order->status === 'shipped') bg-blue-500/20 text-blue-400
                        @else bg-yellow-500/20 text-yellow-400
                        @endif">
                        {{ $order->status_label }}
                    </span>
                    <span class="text-cyan-400 font-bold">₹{{ number_format($order->total_amount) }}</span>
                </div>
            </div>

            <div class="p-4 flex gap-3 items-center">
                <div class="flex gap-2 flex-1 overflow-hidden">
                    @foreach($order->items->take(3) as $item)
                    <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}"
                         class="w-14 h-16 rounded-lg object-cover bg-gray-800"
                         onerror="this.src='https://images.pexels.com/photos/934063/pexels-photo-934063.jpeg?auto=compress&w=100'">
                    @endforeach
                    @if($order->items->count() > 3)
                    <div class="w-14 h-16 rounded-lg bg-gray-800 flex items-center justify-center">
                        <span class="text-gray-400 text-xs">+{{ $order->items->count() - 3 }}</span>
                    </div>
                    @endif
                </div>
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route('orders.show', $order->order_number) }}" class="btn-primary text-sm py-2 px-4">Track Order</a>
                    @if($order->canCancel())
                    <form action="{{ route('orders.cancel', $order->order_number) }}" method="POST">
                        @csrf
                        <button type="submit" class="glass px-4 py-2 rounded-lg text-sm text-red-400 hover:bg-red-500/10 transition-all" style="border: 1px solid rgba(239,68,68,0.2);"
                                onclick="return confirm('Cancel this order?')">Cancel</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">{{ $orders->links('vendor.pagination.custom') }}</div>
    @endif
</div>
@endsection
