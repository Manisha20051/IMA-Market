<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $fillable = [
        'user_id', 'session_id', 'product_id', 'quantity',
        'size', 'color', 'saved_for_later'
    ];

    protected $casts = [
        'saved_for_later' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute(): float
    {
        $price = $this->product->sale_price ?? $this->product->price;
        return $price * $this->quantity;
    }
}
