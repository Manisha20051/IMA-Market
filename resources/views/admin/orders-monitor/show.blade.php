@extends('admin.layout')
@section('title', 'Order Monitor')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <a href="{{ route('super-admin.orders-monitor.index') }}" class="text-cyan-400 text-sm">Back to Orders Monitor</a>
        <h1 class="text-2xl font-bold text-white mt-2">Order {{ $order->order_number }}</h1>
    </div>
    <span class="badge bg-cyan-500/20 text-cyan-300">{{ $order->status_label }}</span>
</div>

<div class="mb-6 p-3 rounded-lg bg-cyan-500/10 border border-cyan-500/30 text-cyan-300 text-sm">
    Read-only monitoring. Seller portals manage packing, shipping, and delivery.
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="glass-card p-5">
        <p class="text-gray-500 text-xs mb-2">CUSTOMER</p>
        <p class="text-white font-medium">{{ $order->user?->name ?? '-' }}</p>
        <p class="text-gray-400 text-sm">{{ $order->user?->email ?? '-' }}</p>
    </div>
    <div class="glass-card p-5">
        <p class="text-gray-500 text-xs mb-2">PAYMENT</p>
        <p class="text-white">{{ ucfirst($order->payment_method) }}</p>
        <p class="text-gray-400 text-sm">{{ ucfirst($order->payment_status) }}</p>
    </div>
    <div class="glass-card p-5">
        <p class="text-gray-500 text-xs mb-2">TOTAL</p>
        <p class="text-white text-xl font-bold">Rs. {{ number_format($order->total_amount, 2) }}</p>
        <p class="text-gray-400 text-sm">{{ $order->created_at->format('M d, Y h:i A') }}</p>
    </div>
</div>

<div class="glass-card overflow-x-auto">
    <table class="admin-table">
        <thead><tr><th>Product</th><th>Stall</th><th>Qty</th><th>Amount</th><th>Seller Status</th><th>Tracking</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
        <tr>
            <td class="text-white">{{ $item->product_name }}</td>
            <td class="text-gray-400">{{ $item->stall?->name ?? '-' }}</td>
            <td class="text-gray-400">{{ $item->quantity }}</td>
            <td class="text-white">Rs. {{ number_format($item->total, 2) }}</td>
            <td class="text-gray-400">{{ ucfirst(str_replace('_', ' ', $item->seller_status ?? 'pending')) }}</td>
            <td class="text-gray-400">{{ $item->seller_tracking_id ?: '-' }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
