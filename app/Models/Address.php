<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'name', 'phone', 'address_line1', 'address_line2',
        'city', 'state', 'pincode', 'country', 'type', 'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute(): string
    {
        $parts = [$this->address_line1];
        if ($this->address_line2) $parts[] = $this->address_line2;
        $parts[] = $this->city . ', ' . $this->state . ' - ' . $this->pincode;
        $parts[] = $this->country;
        return implode(', ', $parts);
    }
}
