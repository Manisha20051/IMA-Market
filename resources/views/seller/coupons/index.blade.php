@extends('seller.layout')
@section('title', 'Coupons')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-white">Coupons</h1>
    <a href="{{ route('seller.coupons.create') }}" class="btn-seller">+ Create Coupon</a>
</div>
<div class="glass-card overflow-x-auto">
    <table class="seller-table">
        <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Usage</th><th>Expires</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($coupons as $coupon)
        <tr>
            <td class="text-white font-mono">{{ $coupon->code }}</td>
            <td class="text-gray-400">{{ ucfirst($coupon->type) }}</td>
            <td class="text-amber-300">{{ $coupon->type === 'percent' ? $coupon->value.'%' : '₹'.$coupon->value }}</td>
            <td class="text-gray-400">{{ $coupon->used_count }}/{{ $coupon->usage_limit ?? '-' }}</td>
            <td class="text-gray-400">{{ $coupon->valid_till?->format('M d, Y') ?? '-' }}</td>
            <td class="{{ $coupon->is_active ? 'text-emerald-400' : 'text-gray-500' }}">{{ $coupon->is_active ? 'Active' : 'Off' }}</td>
            <td><a href="{{ route('seller.coupons.edit', $coupon) }}" class="text-cyan-400 text-sm">Edit</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="py-8 text-center text-gray-500">No stall coupons yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $coupons->links() }}</div>
@endsection
