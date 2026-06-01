@extends('seller.layout')
@section('title', 'Dashboard')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-white">Seller Dashboard</h1>
        <p class="text-gray-500 text-sm mt-1">Manage your stall, products & earnings</p>
    </div>
    <a href="{{ route('seller.products.create') }}" class="btn-seller">+ Add Product</a>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Total Revenue</p>
        <p class="text-xl font-bold text-amber-300">₹{{ number_format($stats['total_revenue']) }}</p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Delivered Revenue</p>
        <p class="text-xl font-bold text-emerald-400">₹{{ number_format($stats['delivered_revenue']) }}</p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Products</p>
        <p class="text-xl font-bold text-white">{{ $stats['products'] }} <span class="text-gray-500 text-sm">({{ $stats['active_products'] }} live)</span></p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Orders</p>
        <p class="text-xl font-bold text-white">{{ $stats['total_orders'] }}</p>
    </div>
    <div class="stat-card border-amber-500/20">
        <p class="text-amber-400 text-xs mb-1">Pending Orders</p>
        <p class="text-xl font-bold text-amber-300">{{ $stats['pending_orders'] }}</p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Paid (Razorpay)</p>
        <p class="text-xl font-bold text-cyan-300">{{ $stats['paid_orders'] }}</p>
    </div>
    <div class="stat-card border-red-500/20">
        <p class="text-red-400 text-xs mb-1">Pending Payments</p>
        <p class="text-xl font-bold text-red-300">{{ $stats['pending_payments'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-white/5 flex justify-between">
            <h2 class="font-semibold text-white">Recent Orders</h2>
            <a href="{{ route('seller.orders.index') }}" class="text-amber-400 text-sm">View all</a>
        </div>
        @forelse($recentOrders as $order)
        <a href="{{ route('seller.orders.show', $order) }}" class="block px-4 py-3 border-b border-white/5 hover:bg-white/5">
            <div class="flex justify-between">
                <div>
                    <p class="text-white text-sm font-medium">{{ $order->order_number }}</p>
                    <p class="text-gray-500 text-xs">{{ $order->user->name }} · {{ ucfirst($order->status) }}</p>
                </div>
                <span class="text-amber-300 text-sm font-bold">₹{{ number_format($order->items->sum('total')) }}</span>
            </div>
        </a>
        @empty
        <p class="p-6 text-gray-500 text-sm text-center">No orders yet</p>
        @endforelse
    </div>

    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-white/5"><h2 class="font-semibold text-white">Top Products</h2></div>
        @forelse($topProducts as $product)
        <div class="px-4 py-3 border-b border-white/5 flex gap-3 items-center">
            <img src="{{ $product->display_image }}" class="w-10 h-12 object-cover rounded" alt="">
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm truncate">{{ $product->name }}</p>
                <p class="text-gray-500 text-xs">{{ $product->sold_count }} sold</p>
            </div>
        </div>
        @empty
        <p class="p-6 text-gray-500 text-sm text-center">Add products to see analytics</p>
        @endforelse
    </div>
</div>

@if($monthlySales->isNotEmpty())
<div class="glass-card mt-6 p-5">
    <h2 class="font-semibold text-white mb-4">Monthly Sales</h2>
    <div class="flex items-end gap-2 h-32">
        @php $max = $monthlySales->max('revenue') ?: 1; @endphp
        @foreach($monthlySales as $row)
        <div class="flex-1 flex flex-col items-center gap-1">
            <div class="w-full rounded-t bg-gradient-to-t from-amber-600/80 to-amber-400/40" style="height: {{ max(4, ($row->revenue / $max) * 100) }}px"></div>
            <span class="text-[10px] text-gray-500">{{ $row->month }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
