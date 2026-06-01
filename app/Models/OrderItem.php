<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'stall_id', 'seller_status', 'seller_rejection_reason',
        'seller_tracking_id', 'seller_courier', 'product_name', 'product_image', 'brand_name',
        'price', 'sale_price', 'quantity', 'size', 'color', 'total',
        'gst_percentage', 'gst_amount', 'commission_amount',
    ];

    public function stall(): BelongsTo
    {
        return $this->belongsTo(Stall::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
