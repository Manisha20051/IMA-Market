<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stallId = auth('seller')->user()->stall_id;

        $stats = [
            'products'         => Product::where('stall_id', $stallId)->count(),
            'active_products'  => Product::where('stall_id', $stallId)->where('is_active', true)->count(),
            'total_orders'     => OrderItem::where('stall_id', $stallId)->distinct('order_id')->count('order_id'),
            'pending_orders'   => Order::whereHas('items', fn ($q) => $q->where('stall_id', $stallId))
                ->whereIn('status', ['pending', 'confirmed', 'packed'])->count(),
            'total_revenue'    => OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
                ->sum('total'),
            'delivered_revenue'=> OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('status', 'delivered'))
                ->sum('total'),
            'pending_payments' => Order::whereHas('items', fn ($q) => $q->where('stall_id', $stallId))
                ->where('payment_status', 'pending')->count(),
            'paid_orders'      => Order::whereHas('items', fn ($q) => $q->where('stall_id', $stallId))
                ->where('payment_status', 'paid')->count(),
        ];

        $recentOrders = Order::with(['user', 'items' => fn ($q) => $q->where('stall_id', $stallId)])
            ->whereHas('items', fn ($q) => $q->where('stall_id', $stallId))
            ->latest()
            ->limit(8)
            ->get();

        $topProducts = Product::where('stall_id', $stallId)
            ->orderByDesc('sold_count')
            ->limit(5)
            ->get();

        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : 'DATE_FORMAT(created_at, "%Y-%m")';

        $monthlySales = OrderItem::where('stall_id', $stallId)
            ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
            ->selectRaw("{$monthExpr} as month, SUM(total) as revenue")
            ->groupByRaw($monthExpr)
            ->orderBy('month')
            ->limit(6)
            ->get();

        return view('seller.dashboard', compact('stats', 'recentOrders', 'topProducts', 'monthlySales'));
    }
}
