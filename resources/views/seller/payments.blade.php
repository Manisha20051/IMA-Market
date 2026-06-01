@extends('seller.layout')
@section('title', 'Payments')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Payments & Settlements</h1>
    <p class="text-gray-500 text-sm mt-1">Razorpay earnings and transaction history for your stall only</p>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Total Earnings</p>
        <p class="text-xl font-bold text-amber-300">₹{{ number_format($stats['total_earnings']) }}</p>
    </div>
    <div class="stat-card border-cyan-500/20">
        <p class="text-cyan-400 text-xs mb-1">Pending Settlement</p>
        <p class="text-xl font-bold text-cyan-300">₹{{ number_format($stats['pending_settlement']) }}</p>
    </div>
    <div class="stat-card border-emerald-500/20">
        <p class="text-emerald-400 text-xs mb-1">Settled (Delivered)</p>
        <p class="text-xl font-bold text-emerald-400">₹{{ number_format($stats['settled']) }}</p>
    </div>
    <div class="stat-card">
        <p class="text-gray-400 text-xs mb-1">Transactions</p>
        <p class="text-xl font-bold text-white">{{ $stats['transaction_count'] }}</p>
    </div>
</div>

<div class="glass-card overflow-hidden">
    <div class="p-4 border-b border-white/5">
        <h2 class="font-semibold text-white">Razorpay Transaction History</h2>
    </div>
    <table class="seller-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($paidOrders as $order)
            @php $stallTotal = $order->items->sum('total'); @endphp
            <tr>
                <td>
                    <a href="{{ route('seller.orders.show', $order) }}" class="text-amber-300 hover:underline">{{ $order->order_number }}</a>
                </td>
                <td class="text-gray-400">{{ $order->user->name }}</td>
                <td class="text-white font-medium">₹{{ number_format($stallTotal) }}</td>
                <td><span class="text-emerald-400 text-xs">{{ ucfirst($order->payment_status) }}</span></td>
                <td class="text-gray-500 text-xs">{{ $order->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-gray-500 py-10">No paid transactions yet</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $paidOrders->links() }}</div>
@endsection
