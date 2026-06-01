<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class SecurityLog extends Model
{
    protected $fillable = [
        'user_id', 'event', 'subject_type', 'subject_id',
        'ip_address', 'user_agent', 'context',
    ];

    protected $casts = [
        'context' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $event, ?Request $request = null, ?Model $subject = null, array $context = []): void
    {
        static::create([
            'user_id'      => $request?->user()?->id,
            'event'        => $event,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id'   => $subject?->getKey(),
            'ip_address'   => $request?->ip(),
            'user_agent'   => $request?->userAgent(),
            'context'      => $context ?: null,
        ]);
    }
}
