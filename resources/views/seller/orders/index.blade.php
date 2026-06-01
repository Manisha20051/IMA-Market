@extends('seller.layout')
@section('title', 'Orders')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <h1 class="text-2xl font-bold text-white">Stall Orders</h1>
    <form method="GET">
        <select name="status" onchange="this.form.submit()" class="form-input-seller text-sm">
            <option value="">All statuses</option>
            @foreach(['pending','confirmed','packed','shipped','out_for_delivery','delivered','cancelled'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="glass-card overflow-x-auto">
    <table class="seller-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Your items</th>
                <th>Payment</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            @php $stallTotal = $order->items->sum('total'); @endphp
            <tr>
                <td class="text-white font-medium">{{ $order->order_number }}</td>
                <td>
                    <p class="text-white text-sm">{{ $order->user->name }}</p>
                    <p class="text-gray-500 text-xs">{{ $order->created_at->format('M d, Y') }}</p>
                </td>
                <td class="text-amber-300 font-bold">₹{{ number_format($stallTotal) }}</td>
                <td>
                    <span class="text-xs {{ $order->payment_status === 'paid' ? 'text-emerald-400' : 'text-amber-400' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                    @if($order->razorpay_payment_id)
                    <p class="text-gray-600 text-[10px] truncate max-w-[120px]">{{ $order->razorpay_payment_id }}</p>
                    @endif
                </td>
                <td class="capitalize text-gray-300 text-sm">{{ str_replace('_', ' ', $order->status) }}</td>
                <td><a href="{{ route('seller.orders.show', $order) }}" class="text-cyan-400 text-sm">Manage →</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-gray-500 py-8">No orders for your stall yet</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
