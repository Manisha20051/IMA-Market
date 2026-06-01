@extends('admin.layout')
@section('title', 'Platform Dashboard')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-white">Marketplace Dashboard</h1>
        <p class="text-gray-500 text-sm mt-1">IMA MARKET platform metrics — not a seller account</p>
    </div>
    <span class="text-sm text-gray-500">{{ now()->format('M d, Y') }}</span>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4 mb-8">
    <div class="stat-card">
        <p class="text-gray-400 text-sm mb-1">Gross Revenue</p>
        <p class="text-2xl font-bold text-white">₹{{ number_format($totalRevenue) }}</p>
    </div>
    <div class="stat-card border-cyan-500/20">
        <p class="text-cyan-400 text-sm mb-1">Platform Commissions</p>
        <p class="text-2xl font-bold text-cyan-300">₹{{ number_format($totalCommissions) }}</p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-sm mb-1">Orders</p>
        <p class="text-2xl font-bold text-white">{{ number_format($totalOrders) }}</p>
    </div>
    <div class="stat-card border-amber-500/20">
        <p class="text-amber-400 text-sm mb-1">Pending Sellers</p>
        <p class="text-2xl font-bold text-amber-300">{{ number_format($pendingSellers) }}</p>
        @if($pendingSellers > 0)
        <a href="{{ route('super-admin.seller-applications.index', ['status' => 'pending']) }}" class="text-xs text-cyan-400 mt-2 inline-block hover:underline">Review →</a>
        @endif
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-sm mb-1">Live Listings</p>
        <p class="text-2xl font-bold text-white">{{ number_format($marketplaceProducts) }}</p>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="stat-card"><p class="text-gray-500 text-xs">Approved Sellers</p><p class="text-xl font-bold text-white">{{ $totalSellers }}</p></div>
    <div class="stat-card"><p class="text-gray-500 text-xs">Customers</p><p class="text-xl font-bold text-white">{{ $totalCustomers }}</p></div>
    <div class="stat-card"><p class="text-gray-500 text-xs">Open Disputes</p><p class="text-xl font-bold text-red-300">{{ $openDisputes }}</p></div>
    <div class="stat-card"><p class="text-gray-500 text-xs">Pending Orders</p><p class="text-xl font-bold text-amber-300">{{ $pendingOrders }}</p></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 glass-card overflow-hidden">
        <div class="p-4 border-b border-white/5 flex justify-between items-center">
            <h2 class="font-semibold text-white">Revenue ({{ now()->year }})</h2>
            <a href="{{ route('super-admin.analytics.index') }}" class="text-cyan-400 text-sm">Analytics →</a>
        </div>
        <div class="p-4 flex items-end gap-2 h-40">
            @php $maxRev = (float) $monthlyRevenue->max('total') ?: 1; @endphp
            @foreach($monthlyRevenue as $row)
            <div class="flex-1 flex flex-col items-center gap-1">
                <div class="w-full rounded-t bg-gradient-to-t from-cyan-600/80 to-cyan-400/40" style="height: {{ max(4, ($row->total / $maxRev) * 120) }}px"></div>
                <span class="text-[10px] text-gray-500">{{ date('M', mktime(0,0,0,$row->month,1)) }}</span>
            </div>
            @endforeach
            @if($monthlyRevenue->isEmpty())
            <p class="text-gray-500 text-sm m-auto">No paid orders yet</p>
            @endif
        </div>
    </div>
    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-white/5"><h2 class="font-semibold text-white">Recent Seller Applications</h2></div>
        @foreach($latestSellers as $stall)
        <a href="{{ route('super-admin.seller-applications.show', $stall) }}" class="block px-4 py-3 border-b border-white/5 hover:bg-white/5">
            <p class="text-white text-sm font-medium">{{ $stall->name }}</p>
            <p class="text-gray-500 text-xs">{{ ucfirst($stall->status) }} · {{ $stall->created_at->diffForHumans() }}</p>
        </a>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass-card p-5">
        <h2 class="font-semibold text-white mb-3">Marketplace Controls</h2>
        <p class="text-gray-400 text-sm">Seller fulfillment and inventory remain inside each verified seller's portal. The platform can monitor orders and intervene through disputes.</p>
        <a href="{{ route('super-admin.orders-monitor.index') }}" class="text-cyan-400 text-sm mt-4 inline-block">Monitor orders →</a>
    </div>
    <div class="glass-card overflow-hidden">
        <div class="p-4 border-b border-white/5"><h2 class="font-semibold text-white">Top Stalls</h2></div>
        @forelse($topStalls as $stall)
        <div class="px-4 py-3 border-b border-white/5 flex justify-between">
            <span class="text-white text-sm">{{ $stall->name }}</span>
            <span class="text-gray-500 text-xs">{{ $stall->products_count }} products</span>
        </div>
        @empty
        <p class="p-6 text-gray-500 text-sm text-center">No approved sellers yet</p>
        @endforelse
    </div>
</div>
@endsection
