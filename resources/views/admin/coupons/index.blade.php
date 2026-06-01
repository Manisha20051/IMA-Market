@extends('admin.layout')
@section('title', 'Coupons')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Coupons</h1>
        <p class="text-gray-400 text-sm mt-1">Platform coupons only. Seller stall coupons remain seller-managed.</p>
    </div>
    <a href="{{ route('super-admin.coupons.create') }}" class="btn-admin">+ Create Coupon</a>
</div>
<div class="glass-card overflow-x-auto">
    <table class="admin-table">
        <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Usage</th><th>Expires</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($coupons as $coupon)
        <tr>
            <td class="text-white font-mono">{{ $coupon->code }}</td>
            <td class="text-gray-400">{{ ucfirst($coupon->type) }}</td>
            <td class="text-cyan-300">{{ $coupon->type === 'percent' ? $coupon->value.'%' : 'Rs. '.$coupon->value }}</td>
            <td class="text-gray-400">{{ $coupon->used_count }}/{{ $coupon->usage_limit ?? '-' }}</td>
            <td class="text-gray-400">{{ $coupon->valid_till?->format('M d, Y') ?? '-' }}</td>
            <td><span class="badge {{ $coupon->is_active ? 'bg-green-500/20 text-green-400' : 'bg-gray-500/20 text-gray-400' }}">{{ $coupon->is_active ? 'Active' : 'Off' }}</span></td>
            <td><a href="{{ route('super-admin.coupons.edit', $coupon) }}" class="text-cyan-400 text-xs">Edit</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-gray-500 py-8">No platform coupons yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $coupons->links() }}</div>
@endsection
