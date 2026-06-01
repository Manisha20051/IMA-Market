<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'coupon_id', 'subtotal', 'discount_amount',
        'shipping_amount', 'tax_amount', 'platform_commission', 'total_amount', 'status', 'payment_status',
        'payment_method', 'razorpay_order_id', 'razorpay_payment_id', 'tracking_id',
        'courier_partner', 'tracking_updates',
        'shipping_address', 'notes', 'estimated_delivery',
        'confirmed_at', 'packed_at', 'shipped_at', 'out_for_delivery_at',
        'delivered_at', 'cancelled_at'
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'tracking_updates' => 'array',
        'estimated_delivery' => 'datetime',
        'confirmed_at' => 'datetime',
        'packed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'out_for_delivery_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public static $statusLabels = [
        'pending' => 'Order Placed',
        'confirmed' => 'Confirmed',
        'packed' => 'Packed',
        'shipped' => 'Shipped',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
    ];

    public static $statusColors = [
        'pending' => 'yellow',
        'confirmed' => 'blue',
        'packed' => 'indigo',
        'shipped' => 'purple',
        'out_for_delivery' => 'orange',
        'delivered' => 'green',
        'cancelled' => 'red',
        'refunded' => 'gray',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::$statusLabels[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::$statusColors[$this->status] ?? 'gray';
    }

    public function getTrackingStepsAttribute(): array
    {
        $steps = [
            'pending' => ['label' => 'Order Placed', 'icon' => 'shopping-bag', 'time' => $this->created_at],
            'confirmed' => ['label' => 'Confirmed', 'icon' => 'check-circle', 'time' => $this->confirmed_at],
            'packed' => ['label' => 'Packed', 'icon' => 'package', 'time' => $this->packed_at],
            'shipped' => ['label' => 'Shipped', 'icon' => 'truck', 'time' => $this->shipped_at],
            'out_for_delivery' => ['label' => 'Out for Delivery', 'icon' => 'map-pin', 'time' => $this->out_for_delivery_at],
            'delivered' => ['label' => 'Delivered', 'icon' => 'home', 'time' => $this->delivered_at],
        ];

        $statusOrder = array_keys($steps);
        $currentIndex = array_search($this->status, $statusOrder);

        foreach ($steps as $key => $step) {
            $stepIndex = array_search($key, $statusOrder);
            $steps[$key]['completed'] = $currentIndex !== false && $stepIndex <= $currentIndex;
            $steps[$key]['current'] = $key === $this->status;
        }

        return $steps;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function canCancel(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
