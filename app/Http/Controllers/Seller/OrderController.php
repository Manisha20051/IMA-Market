<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderNotificationService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderNotificationService $notifications
    ) {}

    public function index(Request $request)
    {
        $stallId = auth('seller')->user()->stall_id;

        $orders = Order::with(['user', 'items' => fn ($q) => $q->where('stall_id', $stallId)])
            ->whereHas('items', fn ($q) => $q->where('stall_id', $stallId))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('seller.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $stallId = auth('seller')->user()->stall_id;

        abort_unless(
            $order->items()->where('stall_id', $stallId)->exists(),
            403
        );

        $order->load(['user', 'items' => fn ($q) => $q->where('stall_id', $stallId)->with('product')]);

        return view('seller.orders.show', compact('order'));
    }

    public function accept(Order $order)
    {
        $this->assertFulfillable($order);
        $this->updateSellerItems($order, [
            'seller_status'           => 'accepted',
            'seller_rejection_reason' => null,
        ]);

        if ($order->status === 'pending') {
            $order->update(['status' => 'confirmed', 'confirmed_at' => now()]);
        }
        $this->syncOverallStatus($order);

        return back()->with('success', 'Order accepted. You can now pack and ship.');
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        $this->updateSellerItems($order, [
            'seller_status'           => 'rejected',
            'seller_rejection_reason' => $request->rejection_reason,
        ]);
        $this->syncOverallStatus($order);

        return back()->with('success', 'Order rejected for your stall items.');
    }

    public function cancel(Request $request, Order $order)
    {
        $this->assertFulfillable($order);
        
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
            'notes' => 'nullable|string|max:500'
        ]);

        $stallId = auth('seller')->user()->stall_id;
        abort_unless($order->items()->where('stall_id', $stallId)->where('seller_status', '!=', 'delivered')->exists(), 403);

        $this->updateSellerItems($order, [
            'seller_status'           => 'rejected',
            'seller_rejection_reason' => $request->cancellation_reason,
        ]);

        $updates = $order->tracking_updates ?? [];
        $updates[] = [
            'message' => "Order cancelled by seller. Reason: {$request->cancellation_reason}. " . ($request->notes ? "Notes: {$request->notes}" : ''),
            'timestamp' => now()->toIso8601String()
        ];
        
        $order->update([
            'tracking_updates' => $updates,
        ]);

        $this->syncOverallStatus($order);
        
        try {
            $this->notifications->onStatusChange($order->fresh(), 'cancelled');
        } catch (\Exception $e) {}

        return back()->with('success', 'Order has been successfully cancelled.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->assertFulfillable($order);
        $stallId = auth('seller')->user()->stall_id;
        abort_unless($order->items()->where('stall_id', $stallId)->where('seller_status', '!=', 'rejected')->exists(), 403);

        $request->validate([
            'status' => 'required|in:packed,shipped,out_for_delivery,delivered',
        ]);

        $sellerStatus = match ($request->status) {
            'packed' => 'packed',
            'shipped' => 'shipped',
            'out_for_delivery' => 'shipped',
            'delivered' => 'delivered',
            default => 'accepted',
        };

        $this->updateSellerItems($order, ['seller_status' => $sellerStatus]);

        $this->syncOverallStatus($order);
        $this->notifications->onStatusChange($order->fresh(), $order->fresh()->status);

        return back()->with('success', 'Fulfillment status updated.');
    }

    public function updateTracking(Request $request, Order $order)
    {
        $this->assertFulfillable($order);
        $stallId = auth('seller')->user()->stall_id;
        abort_unless($order->items()->where('stall_id', $stallId)->exists(), 403);

        $data = $request->validate([
            'tracking_id'     => 'nullable|string|max:100',
            'courier_partner' => 'nullable|string|max:100',
            'update_note'     => 'nullable|string|max:500',
        ]);

        $this->updateSellerItems($order, [
            'seller_tracking_id' => $data['tracking_id'] ?? null,
            'seller_courier'     => $data['courier_partner'] ?? null,
            'seller_status'      => 'shipped',
        ]);

        $updates = $order->tracking_updates ?? [];
        if (! empty($data['update_note'])) {
            $updates[] = ['message' => $data['update_note'], 'timestamp' => now()->toIso8601String()];
        }

        $order->update([
            'tracking_id'      => $data['tracking_id'] ?? $order->tracking_id,
            'courier_partner'  => $data['courier_partner'] ?? $order->courier_partner,
            'tracking_updates' => $updates,
        ]);
        $this->syncOverallStatus($order);

        return back()->with('success', 'Tracking updated for customer.');
    }

    private function updateSellerItems(Order $order, array $attributes): void
    {
        $stallId = auth('seller')->user()->stall_id;
        abort_unless($order->items()->where('stall_id', $stallId)->exists(), 403);

        OrderItem::where('order_id', $order->id)
            ->where('stall_id', $stallId)
            ->update($attributes);
    }

    private function syncOverallStatus(Order $order): void
    {
        $statuses = $order->items()->pluck('seller_status');

        $status = match (true) {
            $statuses->isNotEmpty() && $statuses->every(fn ($value) => $value === 'delivered') => 'delivered',
            $statuses->contains('shipped') => 'shipped',
            $statuses->contains('packed') => 'packed',
            $statuses->contains('accepted') => 'confirmed',
            $statuses->isNotEmpty() && $statuses->every(fn ($value) => $value === 'rejected') => 'cancelled',
            default => 'pending',
        };

        $updates = ['status' => $status];
        match ($status) {
            'confirmed' => $updates['confirmed_at'] = $order->confirmed_at ?? now(),
            'packed' => $updates['packed_at'] = $order->packed_at ?? now(),
            'shipped' => $updates['shipped_at'] = $order->shipped_at ?? now(),
            'delivered' => $updates['delivered_at'] = $order->delivered_at ?? now(),
            'cancelled' => $updates['cancelled_at'] = $order->cancelled_at ?? now(),
            default => null,
        };

        $order->update($updates);
    }

    private function assertFulfillable(Order $order): void
    {
        abort_unless($order->payment_method === 'cod' || $order->payment_status === 'paid', 403);
    }
}
