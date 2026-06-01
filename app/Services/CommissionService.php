<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Stall;

class CommissionService
{
    public function calculateForItem(OrderItem $item, Stall $stall): float
    {
        $rate = (float) ($stall->commission_rate ?? config('marketplace.default_commission_rate', 10));

        return round(((float) $item->total) * ($rate / 100), 2);
    }

    public function applyToOrder(Order $order): void
    {
        $order->load('items.stall');
        $totalCommission = 0;

        foreach ($order->items as $item) {
            if (! $item->stall) {
                continue;
            }

            $commission = $this->calculateForItem($item, $item->stall);
            $item->update(['commission_amount' => $commission]);
            $totalCommission += $commission;
        }

        $order->update(['platform_commission' => $totalCommission]);
    }
}
