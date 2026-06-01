@extends('seller.layout')
@section('title', 'Analytics')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Sales Analytics</h1>
    <p class="text-gray-500 text-sm mt-1">Your stall performance — only your data</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Total Revenue</p>
        <p class="text-2xl font-bold text-amber-300">₹{{ number_format($stats['total_revenue']) }}</p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Units Sold</p>
        <p class="text-2xl font-bold text-white">{{ number_format($stats['units_sold']) }}</p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Avg. Line Value</p>
        <p class="text-2xl font-bold text-cyan-300">₹{{ number_format($stats['avg_order_value'], 0) }}</p>
    </div>
</div>

@if($monthlySales->isNotEmpty())
<div class="glass-card p-5 mb-8">
    <h2 class="font-semibold text-white mb-4">Monthly Revenue</h2>
    <div class="flex items-end gap-2 h-40">
        @php $max = $monthlySales->max('revenue') ?: 1; @endphp
        @foreach($monthlySales as $row)
        <div class="flex-1 flex flex-col items-center gap-1 min-w-0">
            <div class="w-full rounded-t bg-gradient-to-t from-amber-600/80 to-amber-400/40" style="height: {{ max(8, ($row->revenue / $max) * 120) }}px"></div>
            <span class="text-[10px] text-gray-500 truncate w-full text-center">{{ $row->month }}</span>
            <span class="text-[9px] text-amber-400/80">₹{{ number_format($row->revenue / 1000, 1) }}k</span>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-white/5"><h2 class="font-semibold text-white">Top Products</h2></div>
        @forelse($topProducts as $product)
        <div class="px-4 py-3 border-b border-white/5 flex justify-between items-center">
            <div>
                <p class="text-white text-sm">{{ $product->name }}</p>
                <p class="text-gray-500 text-xs">{{ $product->sold_count }} sold · ₹{{ number_format($product->price) }}</p>
            </div>
        </div>
        @empty
        <p class="p-6 text-gray-500 text-sm text-center">No sales data yet</p>
        @endforelse
    </div>

    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-white/5"><h2 class="font-semibold text-white">Top Earners by Product</h2></div>
        @forelse($categoryBreakdown as $row)
        <div class="px-4 py-3 border-b border-white/5 flex justify-between">
            <p class="text-white text-sm truncate">{{ $row->product?->name ?? 'Product #' . $row->product_id }}</p>
            <span class="text-amber-300 text-sm font-bold shrink-0 ml-2">₹{{ number_format($row->revenue) }}</span>
        </div>
        @empty
        <p class="p-6 text-gray-500 text-sm text-center">No paid orders yet</p>
        @endforelse
    </div>
</div>
@endsection
