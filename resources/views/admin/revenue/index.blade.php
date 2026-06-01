@extends('admin.layout')
@section('title', 'Revenue Analytics')

@section('content')
<h1 class="text-2xl font-bold text-white mb-6">Revenue Analytics</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="stat-card"><p class="text-gray-400 text-sm">Marketplace GMV</p><p class="text-2xl font-bold text-white">₹{{ number_format($totalRevenue) }}</p></div>
    <div class="stat-card border-cyan-500/20"><p class="text-cyan-400 text-sm">Platform Revenue</p><p class="text-2xl font-bold text-cyan-300">₹{{ number_format($totalCommission) }}</p></div>
    <div class="stat-card"><p class="text-gray-400 text-sm">Verified Sellers</p><p class="text-2xl font-bold text-white">{{ number_format($sellerCount) }}</p></div>
</div>
<div class="glass-card p-5">
    <h2 class="text-white font-semibold mb-4">Monthly Collection Summary</h2>
    @forelse($monthlyRevenue as $month)
    <div class="grid grid-cols-3 gap-3 py-3 border-b border-white/5 text-sm">
        <span class="text-gray-400">{{ $month->month }}</span>
        <span class="text-white">GMV ₹{{ number_format($month->revenue) }}</span>
        <span class="text-cyan-300">Commission ₹{{ number_format($month->commission) }}</span>
    </div>
    @empty
    <p class="text-gray-500 text-sm">No paid orders recorded yet.</p>
    @endforelse
</div>
@endsection
