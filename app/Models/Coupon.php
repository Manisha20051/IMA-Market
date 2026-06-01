<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'description', 'type', 'value', 'min_order_amount',
        'max_discount', 'usage_limit', 'used_count', 'per_user_limit',
        'valid_from', 'valid_till', 'is_active', 'stall_id'
    ];

    public function stall(): BelongsTo
    {
        return $this->belongsTo(Stall::class);
    }

    protected $casts = [
        'is_active' => 'boolean',
        'valid_from' => 'date',
        'valid_till' => 'date',
    ];

    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($this->valid_from && Carbon::now()->lt($this->valid_from)) return false;
        if ($this->valid_till && Carbon::now()->gt($this->valid_till)) return false;
        return true;
    }

    public function calculateDiscount(float $amount): float
    {
        if ($amount < $this->min_order_amount) return 0;

        if ($this->type === 'percent') {
            $discount = ($amount * $this->value) / 100;
            if ($this->max_discount) {
                $discount = min($discount, $this->max_discount);
            }
            return $discount;
        }

        return min($this->value, $amount);
    }
}
