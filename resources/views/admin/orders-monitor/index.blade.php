@extends('admin.layout')
@section('title', 'Orders Monitor')

@section('content')
<div class="flex justify-between items-end mb-8 gap-4 flex-wrap">
    <div>
        <h1 class="text-2xl font-bold text-white">Orders Monitor</h1>
        <p class="text-gray-400 text-sm mt-1">Read-only marketplace oversight. Fulfillment is controlled by each seller.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Order or customer" class="bg-gray-900 border border-white/10 text-white rounded-lg px-3 py-2 text-sm">
        <select name="status" class="bg-gray-900 border border-white/10 text-white rounded-lg px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach($statuses as $status => $label)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-admin">Filter</button>
    </form>
</div>

<div class="glass-card overflow-x-auto">
    <table class="admin-table">
        <thead><tr><th>Order</th><th>Customer</th><th>Stalls</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
        @forelse($orders as $order)
        <tr>
            <td class="text-white font-mono">{{ $order->order_number }}</td>
            <td class="text-gray-400">{{ $order->user?->name ?? '-' }}</td>
            <td class="text-gray-400">{{ $order->items->pluck('stall.name')->filter()->unique()->implode(', ') ?: '-' }}</td>
            <td class="text-white">Rs. {{ number_format($order->total_amount, 2) }}</td>
            <td class="text-gray-400">{{ ucfirst($order->payment_status) }}</td>
            <td><span class="badge bg-cyan-500/20 text-cyan-300">{{ $order->status_label }}</span></td>
            <td class="text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
            <td><a href="{{ route('super-admin.orders-monitor.show', $order) }}" class="text-cyan-400 text-xs">View</a></td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center text-gray-500 py-8">No orders found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
