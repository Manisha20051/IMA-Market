<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\Product;
use App\Models\Stall;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('super-admin.dashboard.stats', 120, function () {
            return [
                'totalRevenue'      => Order::where('payment_status', 'paid')->sum('total_amount'),
                'totalCommissions'  => Order::where('payment_status', 'paid')->sum('platform_commission'),
                'totalOrders'       => Order::count(),
                'pendingOrders'     => Order::where('status', 'pending')->count(),
                'marketplaceProducts' => Product::marketplaceVisible()->count(),
                'totalCustomers'    => User::where('role', User::ROLE_CUSTOMER)->count(),
                'totalSellers'      => Stall::where('status', Stall::STATUS_APPROVED)->count(),
                'pendingSellers'    => Stall::where('status', Stall::STATUS_PENDING)->count(),
                'openDisputes'      => Dispute::where('status', 'open')->count(),
            ];
        });

        $latestSellers = Stall::with('owner')->latest()->limit(6)->get();

        $monthExpression = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%m', created_at)"
            : 'MONTH(created_at)';

        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->selectRaw("{$monthExpression} as month, SUM(platform_commission) as total")
            ->whereYear('created_at', now()->year)
            ->groupByRaw($monthExpression)
            ->orderByRaw($monthExpression)
            ->get();

        $topStalls = Stall::public()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->orderByDesc('products_count')
            ->limit(6)
            ->get();

        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.dashboard', array_merge($stats, compact(
            'latestSellers', 'monthlyRevenue', 'topStalls', 'ordersByStatus'
        )));
    }
}
