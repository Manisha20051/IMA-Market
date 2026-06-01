@extends('seller.layout')
@section('title', 'Customers')

@section('content')
<h1 class="text-2xl font-bold text-white mb-6">Customers</h1>
<div class="glass-card overflow-x-auto">
    <table class="seller-table">
        <thead><tr><th>Customer</th><th>Orders From Your Stall</th><th>Sales Value</th><th>Last Order</th></tr></thead>
        <tbody>
        @forelse($customers as $customer)
        <tr>
            <td><p class="text-white">{{ $customer->name }}</p><p class="text-gray-500 text-xs">{{ $customer->email }}</p></td>
            <td class="text-gray-300">{{ $customer->order_count }}</td>
            <td class="text-amber-300 font-semibold">₹{{ number_format($customer->total_spend) }}</td>
            <td class="text-gray-400">{{ \Carbon\Carbon::parse($customer->last_order_at)->format('M d, Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="py-8 text-center text-gray-500">Customers will appear after your first order.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $customers->links() }}</div>
@endsection
