@extends('admin.layout')
@section('title', 'Analytics')

@section('content')
<h1 class="text-2xl font-bold text-white mb-6">Analytics</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="stat-card"><p class="text-gray-400 text-sm">Total Revenue</p><p class="text-2xl font-bold text-cyan-400">₹{{ number_format($totalRevenue) }}</p></div>
    <div class="stat-card"><p class="text-gray-400 text-sm">Pending Orders</p><p class="text-2xl font-bold text-amber-300">{{ $pendingOrders }}</p></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass-card p-5">
        <h2 class="text-white font-semibold mb-4">Top Selling Products</h2>
        @foreach($topProducts as $i => $product)
        <div class="flex justify-between py-2 border-b border-white/5 text-sm">
            <span class="text-gray-300">{{ $i + 1 }}. {{ Str::limit($product->name, 35) }}</span>
            <span class="text-cyan-400">{{ $product->sold_count }} sold</span>
        </div>
        @endforeach
    </div>
    <div class="glass-card p-5">
        <h2 class="text-white font-semibold mb-4">Category Performance</h2>
        @foreach($categoryPerformance as $row)
        <div class="flex justify-between py-2 border-b border-white/5 text-sm">
            <span class="text-gray-300">{{ $row->category?->name ?? 'Unknown' }}</span>
            <span class="text-cyan-400">{{ $row->total_sold }} units</span>
        </div>
        @endforeach
    </div>
</div>

@if($monthlyRevenue->isNotEmpty())
<div class="glass-card p-5 mt-6">
    <h2 class="text-white font-semibold mb-4">Monthly Revenue</h2>
    <div class="space-y-2">
        @foreach($monthlyRevenue as $m)
        <div class="flex justify-between text-sm">
            <span class="text-gray-400">{{ $m->month }}</span>
            <span class="text-white">₹{{ number_format($m->revenue) }} ({{ $m->orders }} orders)</span>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
