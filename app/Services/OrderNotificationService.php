<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Order;

class OrderNotificationService
{
    public function onStatusChange(Order $order, string $newStatus): void
    {
        $messages = [
            'confirmed'          => 'Your order has been confirmed and is being prepared.',
            'packed'             => 'Your order has been packed and is ready to ship.',
            'shipped'            => 'Your order has been shipped.' . ($order->tracking_id ? " Tracking: {$order->tracking_id}" : ''),
            'out_for_delivery'   => 'Your order is out for delivery!',
            'delivered'          => 'Your order has been delivered. Thank you for shopping with IMA MARKET!',
            'cancelled'          => 'Your order has been cancelled.',
        ];

        if (! isset($messages[$newStatus])) {
            return;
        }

        Notification::notifyUser(
            $order->user_id,
            'order_' . $newStatus,
            'Order ' . $order->order_number,
            $messages[$newStatus],
            ['order_number' => $order->order_number, 'status' => $newStatus]
        );
    }
}
