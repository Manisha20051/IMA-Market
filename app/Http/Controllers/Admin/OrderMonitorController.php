<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderMonitorController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['user', 'items.stall'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->string('search')->toString());

                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($query) => $query
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders-monitor.index', [
            'orders' => $orders,
            'statuses' => Order::$statusLabels,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.stall']);

        return view('admin.orders-monitor.show', compact('order'));
    }
}
