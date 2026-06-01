<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StallReview extends Model
{
    protected $fillable = ['stall_id', 'user_id', 'rating', 'comment'];

    public function stall(): BelongsTo
    {
        return $this->belongsTo(Stall::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
