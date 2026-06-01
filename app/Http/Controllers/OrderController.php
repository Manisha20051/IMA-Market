<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items', 'items.product', 'coupon'])
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }

    public function track(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return response()->json([
            'order_number'      => $order->order_number,
            'status'            => $order->status,
            'status_label'      => $order->status_label,
            'tracking_id'       => $order->tracking_id,
            'courier_partner'   => $order->courier_partner,
            'tracking_steps'    => $order->tracking_steps,
            'tracking_updates'  => $order->tracking_updates ?? [],
            'estimated_delivery'=> $order->estimated_delivery?->toIso8601String(),
        ]);
    }

    public function cancel(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (!$order->canCancel()) {
            return back()->with('error', 'This order cannot be cancelled.');
        }

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        if ($order->payment_method === 'cod' || $order->payment_status === 'paid') {
            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }
        }

        return back()->with('success', 'Order cancelled successfully.');
    }

    public function invoice(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items', 'items.product', 'user'])
            ->firstOrFail();

        return view('orders.invoice', compact('order'));
    }
}
