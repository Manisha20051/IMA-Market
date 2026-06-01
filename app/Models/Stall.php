<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Stall extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id', 'name', 'slug', 'logo', 'banner', 'description', 'category',
        'verified', 'status', 'aadhaar_front', 'aadhaar_back', 'shop_photo',
        'phone', 'email', 'address', 'rejection_reason', 'approved_at',
        'rating', 'review_count', 'follower_count', 'commission_rate',
    ];

    protected $casts = [
        'verified'        => 'boolean',
        'approved_at'     => 'datetime',
        'rating'          => 'decimal:2',
        'commission_rate' => 'decimal:2',
    ];

    protected $appends = [
        'aadhaar_front_url',
        'aadhaar_back_url',
        'shop_photo_url',
        'logo_url',
        'banner_url',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SUSPENDED = 'suspended';

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(StallReview::class);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'stall_followers')->withTimestamps();
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED)->where('verified', true);
    }

    public function scopePublic($query)
    {
        return $query->approved();
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED && $this->verified;
    }

    public function isFollowedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->followers()->where('user_id', $user->id)->exists();
    }

    public function recalculateRating(): void
    {
        $stats = $this->reviews()->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')->first();
        $this->update([
            'rating'       => round((float) ($stats->avg_rating ?? 0), 2),
            'review_count' => (int) ($stats->total ?? 0),
        ]);
    }

    public function syncFollowerCount(): void
    {
        $this->update(['follower_count' => $this->followers()->count()]);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function getAadhaarFrontUrlAttribute(): ?string
    {
        return $this->storageUrl($this->aadhaar_front);
    }

    public function getAadhaarBackUrlAttribute(): ?string
    {
        return $this->storageUrl($this->aadhaar_back);
    }

    public function getShopPhotoUrlAttribute(): ?string
    {
        return $this->storageUrl($this->shop_photo);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->isExternalUrl($this->logo)) {
            return $this->logo;
        }

        return $this->storageUrl($this->logo);
    }

    public function getBannerUrlAttribute(): ?string
    {
        if ($this->isExternalUrl($this->banner)) {
            return $this->banner;
        }

        return $this->storageUrl($this->banner);
    }

    private function storageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if ($this->isExternalUrl($path)) {
            return $path;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        if (Storage::disk('public')->exists($normalized)) {
            return asset('storage/' . $normalized);
        }

        return asset('storage/' . $normalized);
    }

    private function isExternalUrl(?string $path): bool
    {
        return is_string($path) && (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'));
    }
}
