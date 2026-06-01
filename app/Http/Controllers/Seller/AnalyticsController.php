<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $stallId = auth('seller')->user()->stall_id;

        $topProducts = Product::where('stall_id', $stallId)
            ->orderByDesc('sold_count')
            ->limit(10)
            ->get();

        $monthlySales = $this->monthlySalesQuery($stallId);

        $categoryBreakdown = OrderItem::where('stall_id', $stallId)
            ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
            ->select('product_id', DB::raw('SUM(total) as revenue'), DB::raw('SUM(quantity) as units'))
            ->groupBy('product_id')
            ->orderByDesc('revenue')
            ->limit(8)
            ->with('product')
            ->get();

        $stats = [
            'total_revenue' => OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
                ->sum('total'),
            'units_sold' => OrderItem::where('stall_id', $stallId)->sum('quantity'),
            'avg_order_value' => OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
                ->avg('total') ?? 0,
        ];

        return view('seller.analytics', compact('topProducts', 'monthlySales', 'categoryBreakdown', 'stats'));
    }

    private function monthlySalesQuery(int $stallId)
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            return OrderItem::where('stall_id', $stallId)
                ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
                ->selectRaw("strftime('%Y-%m', created_at) as month, SUM(total) as revenue")
                ->groupByRaw("strftime('%Y-%m', created_at)")
                ->orderBy('month')
                ->limit(12)
                ->get();
        }

        return OrderItem::where('stall_id', $stallId)
            ->whereHas('order', fn ($q) => $q->where('payment_status', 'paid'))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total) as revenue')
            ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
            ->orderBy('month')
            ->limit(12)
            ->get();
    }
}
