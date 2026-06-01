<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Stall;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $topProducts = Product::marketplaceVisible()->orderByDesc('sold_count')
            ->with('category')
            ->limit(15)
            ->get();

        $categoryPerformance = Product::marketplaceVisible()->select('category_id', DB::raw('SUM(sold_count) as total_sold'), DB::raw('COUNT(*) as product_count'))
            ->groupBy('category_id')
            ->with('category')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : 'DATE_FORMAT(created_at, "%Y-%m")';

        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->selectRaw("{$monthExpression} as month, SUM(total_amount) as revenue, COUNT(*) as orders")
            ->groupByRaw($monthExpression)
            ->orderBy('month')
            ->limit(12)
            ->get();

        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();

        return view('admin.analytics.index', compact(
            'topProducts', 'categoryPerformance', 'monthlyRevenue', 'totalRevenue', 'pendingOrders'
        ));
    }

    public function revenue()
    {
        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', orders.created_at)"
            : 'DATE_FORMAT(orders.created_at, "%Y-%m")';

        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->selectRaw("{$monthExpression} as month, SUM(total_amount) as revenue, SUM(platform_commission) as commission, COUNT(*) as orders")
            ->groupByRaw($monthExpression)
            ->orderByDesc('month')
            ->limit(12)
            ->get();

        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalCommission = Order::where('payment_status', 'paid')->sum('platform_commission');
        $sellerCount = Stall::approved()->count();

        return view('admin.revenue.index', compact('monthlyRevenue', 'totalRevenue', 'totalCommission', 'sellerCount'));
    }
}
