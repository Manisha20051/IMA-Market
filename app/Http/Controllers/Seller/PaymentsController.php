<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;

class PaymentsController extends Controller
{
    public function index()
    {
        $stallId = auth('seller')->user()->stall_id;

        $paidOrders = Order::with(['user', 'items' => fn ($q) => $q->where('stall_id', $stallId)])
            ->whereHas('items', fn ($q) => $q->where('stall_id', $stallId))
            ->where('payment_status', 'paid')
            ->latest()
            ->paginate(15);

        $stats = [
            'total_earnings' => OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
                ->sum('total'),
            'pending_settlement' => OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid')->where('status', '!=', 'delivered'))
                ->sum('total'),
            'settled' => OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid')->where('status', 'delivered'))
                ->sum('total'),
            'transaction_count' => Order::whereHas('items', fn ($q) => $q->where('stall_id', $stallId))
                ->where('payment_status', 'paid')
                ->count(),
        ];

        return view('seller.payments', compact('paidOrders', 'stats'));
    }
}
